<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryType;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class NotificationApiController extends Controller
{
    /**
     * POST /api/v1/notifications/inventory-order-sent
     *
     * Triggered by Encore-Cloud when an order is sent to inventory.
     * Generates in-app notifications for relevant Encorecustom_ecomerce users
     * using the configured `key_inventory_order_sent_from_cloud` template.
     */
    public function inventoryOrderSent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ec_order_id'       => 'required|integer|min:1',
            'order_no'          => 'nullable|string|max:100',
            'inventory_type_id' => 'nullable|integer|min:1',
            'sent_by_id'        => 'nullable|integer|min:1',
            'sent_by_name'      => 'nullable|string|max:150',
            'items_count'       => 'nullable|integer|min:0',
            'organization_name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $ecOrderId        = (int) $validated['ec_order_id'];
            $orderNo          = trim((string) ($validated['order_no'] ?? '')) ?: (string) $ecOrderId;
            $inventoryTypeId  = isset($validated['inventory_type_id']) ? (int) $validated['inventory_type_id'] : null;
            $sentByName       = trim((string) ($validated['sent_by_name'] ?? '')) ?: 'Encore Cloud Staff';
            $itemsCount       = (int) ($validated['items_count'] ?? 0);
            $organizationName = trim((string) ($validated['organization_name'] ?? '')) ?: 'N/A';

            $inventoryTypeName = 'N/A';
            if ($inventoryTypeId) {
                $inventoryType = InventoryType::find($inventoryTypeId);
                if ($inventoryType) {
                    $inventoryTypeName = $inventoryType->name;
                }
            }

            $actionUrl = route('inventory_orders.system.order', $ecOrderId);

            $sent = app_Notify()->sendNotification('key_inventory_order_sent_from_cloud', [
                '{ec_order_id}'       => (string) $ecOrderId,
                '{order_no}'          => $orderNo,
                '{inventory_type}'    => $inventoryTypeName,
                '{sent_by}'           => $sentByName,
                '{items_count}'       => (string) $itemsCount,
                '{organization_name}' => $organizationName,
            ], [
                'inventory_type_id' => $inventoryTypeId,
                'category'          => 'inventory_order_sent',
                'action_url'        => $actionUrl,
                'meta'              => [
                    'source'            => 'encore_cloud',
                    'ec_order_id'       => $ecOrderId,
                    'order_no'          => $orderNo,
                    'inventory_type_id' => $inventoryTypeId,
                    'inventory_type'    => $inventoryTypeName,
                    'sent_by_id'        => isset($validated['sent_by_id']) ? (int) $validated['sent_by_id'] : null,
                    'sent_by_name'      => $sentByName,
                    'organization_name' => $organizationName,
                ],
            ]);

            $emailSent = false;
            try {
                $inventoryUserEmails = [];
                if ($inventoryTypeId) {
                    $inventoryUserEmails = User::where('inventory_id', $inventoryTypeId)
                        ->where('is_active', 1)
                        ->where('is_customer', 0)
                        ->whereNotNull('email')
                        ->pluck('email')
                        ->toArray();
                }

                $emailSent = email_Notify()->sendEmailFromTemplate('key_email_inventory_order_sent_from_cloud', [
                    'ecOrderId'        => (string) $ecOrderId,
                    'orderNo'          => $orderNo,
                    'inventoryType'    => $inventoryTypeName,
                    'sentBy'           => $sentByName,
                    'itemsCount'       => (string) $itemsCount,
                    'organizationName' => $organizationName,
                    'actionUrl'        => $actionUrl,
                    'additional_to'    => $inventoryUserEmails,
                ]);
            } catch (\Throwable $emailEx) {
                Log::warning('Failed to send Encore-Cloud inventory order email notification: ' . $emailEx->getMessage(), [
                    'ec_order_id' => $ecOrderId,
                ]);
            }

            if (!$sent) {
                return response()->json([
                    'success'    => false,
                    'message'    => 'Notification template not found or failed to dispatch.',
                    'email_sent' => $emailSent,
                ], 404);
            }

            return response()->json([
                'success'    => true,
                'message'    => 'Inventory order notification dispatched successfully.',
                'email_sent' => $emailSent,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch Encore-Cloud inventory order notification: ' . $e->getMessage(), [
                'ec_order_id' => $validated['ec_order_id'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch notification.',
            ], 500);
        }
    }
}
