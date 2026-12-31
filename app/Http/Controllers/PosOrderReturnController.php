<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\SalesChannelSubProduct;
use App\Models\SubProductDbModel;
use App\Services\DailyBalanceService;
use App\Services\OrderReturnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PosOrderReturnController extends Controller
{
    public function create(Request $request, $id)
    {
        $order = Order::with([
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns.items.subProduct',
            'returns.transactions',
        ])
            ->where('inventory_type_id', DailyBalanceService::getPosInventoryTypeId())
            ->where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
            ->findOrFail($id);

        // Parse preselected order_item IDs from ?items=1,2,3
        $preselectedIds = collect(explode(',', (string) $request->query('items', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        // Load available POS sub-products for quick exchange product selection
        $allowed = SalesChannelSubProduct::getInStockForSalesChannel(DailyBalanceService::getPosSalesChannelId());
        $allowedSubProductIds = $allowed['sub_product_ids'];
        $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
        $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

        $subProducts = SubProductDbModel::with([
            'productDetails',
            'masterStock' => function ($q) use ($allowedInventoryTypeIds) {
                $q->whereIn('inventory_type_id', $allowedInventoryTypeIds)
                    ->where('stock_qty', '>', 0)
                    ->with(['size', 'color']);
            },
        ])
            ->where('active', 1)
            ->whereIn('id', $allowedSubProductIds)
            ->get();

        SalesChannelSubProduct::filterLoadedMasterStocks($subProducts, $inventoryTypesBySubProduct);

        $exchangeCatalog = $subProducts->map(function ($sub) {
            $stocks = $sub->masterStock->map(function ($st) {
                return [
                    'stock_id' => $st->id,
                    'barcode' => $st->barcode,
                    'size_id' => $st->size_id,
                    'size_name' => $st->size?->size_name ?? 'Standard',
                    'color_master_id' => $st->color_master_id,
                    'color_hex' => $st->color?->hex ?? null,
                    'color_name' => $st->color?->pantone_code ?? null,
                    'stock_qty' => (int) $st->stock_qty,
                    'unit_price' => (float) ($st->unit_price ?? 0),
                ];
            })->values();

            $minPrice = $stocks->min('unit_price') ?? 0;

            return [
                'id' => $sub->id,
                'sub_product_no' => $sub->sub_product_no,
                'name' => $sub->product_name ?? ($sub->productDetails?->product_name ?? 'N/A'),
                'img' => $sub->mockup_img_1
                    ? 'https://encr.co/assets/' . $sub->mockup_img_1
                    : asset('assets/img/products/default_product.png'),
                'price' => (float) $minPrice,
                'total_stock' => (int) $stocks->sum('stock_qty'),
                'stocks' => $stocks,
            ];
        })->filter(fn ($p) => $p['total_stock'] > 0)->values();

        $effectiveTaxRate = OrderReturnService::resolveOrderTaxRate($order);

        return view('pages.pos.pos_order.return', [
            'order' => $order,
            'effectiveTaxRate' => $effectiveTaxRate,
            'preselectedIds' => $preselectedIds,
            'exchangeCatalog' => $exchangeCatalog,
            'reasons' => OrderReturnService::REASONS,
            'conditions' => OrderReturnService::CONDITIONS,
            'isShopOpen' => DailyBalanceService::isSystemOpen(),
        ]);
    }

    public function preview(Request $request, $id)
    {
        try {
            $order = Order::with('orderItems')
                ->where('inventory_type_id', DailyBalanceService::getPosInventoryTypeId())
                ->where('sales_channel_id', DailyBalanceService::getPosSalesChannelId())
                ->findOrFail($id);

            $calc = OrderReturnService::calculateTotals(
                $order,
                $request->input('returned_items', []),
                $request->input('exchange_items', []),
                [
                    'settlement_method' => $request->input('settlement_method', 'cash'),
                    'exchange_tax_rate' => $request->input('exchange_tax_rate'),
                ]
            );

            return response()->json([
                'success' => true,
                'calculation' => [
                    'return_type' => $calc['return_type'],
                    'scenario' => $calc['scenario'],
                    'sales_tax_rate' => $calc['sales_tax_rate'],
                    'returned_sub_total' => $calc['returned_sub_total'],
                    'returned_discount' => $calc['returned_discount'],
                    'returned_tax' => $calc['returned_tax'],
                    'return_credit_total' => $calc['return_credit_total'],
                    'exchange_sub_total' => $calc['exchange_sub_total'],
                    'exchange_discount' => $calc['exchange_discount'],
                    'exchange_tax_rate' => $calc['exchange_tax_rate'],
                    'exchange_tax' => $calc['exchange_tax'],
                    'net_tax_amount' => $calc['net_tax_amount'],
                    'tax_action' => $calc['tax_action'],
                    'exchange_total' => $calc['exchange_total'],
                    'net_amount' => $calc['net_amount'],
                    'processing_fee' => $calc['processing_fee'],
                    'customer_payable_with_fee' => $calc['customer_payable_with_fee'],
                    'refund_due_to_customer' => $calc['refund_due_to_customer'],
                ],
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'returned_items' => 'required|array|min:1',
            'returned_items.*.order_item_id' => 'required|integer',
            'returned_items.*.quantity' => 'required|integer|min:1',
            'returned_items.*.reason' => 'nullable|string|max:100',
            'returned_items.*.condition' => 'nullable|in:good,damaged,defective',
            'returned_items.*.restock' => 'nullable|boolean',
            'exchange_items' => 'nullable|array',
            'exchange_items.*.sub_product_id' => 'required_with:exchange_items|integer',
            'exchange_items.*.stock_id' => 'nullable|integer',
            'exchange_items.*.barcode' => 'nullable|string',
            'exchange_items.*.size_id' => 'nullable|integer',
            'exchange_items.*.color_id' => 'nullable|integer',
            'exchange_items.*.color_master_id' => 'nullable|integer',
            'exchange_items.*.qty' => 'required_with:exchange_items|integer|min:1',
            'exchange_items.*.price' => 'required_with:exchange_items|numeric|min:0',
            'settlement_method' => 'nullable|in:cash,card,none',
            'customer_cash' => 'nullable|numeric|min:0',
            'card_type' => 'nullable|string|max:50',
            'card_last_four' => 'nullable|string|max:10',
            'exchange_tax_rate' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $orderReturn = OrderReturnService::processPosReturn(
                (int) $id,
                $validated,
                auth()->user()
            );

            // Send POS Return/Exchange in-app notification
            try {
                $refundedVal = (float) ($orderReturn->refunded_amount ?? 0);
                $additionalPaidVal = (float) ($orderReturn->additional_paid_amount ?? 0);
                $totalAdditionalWithFee = round($additionalPaidVal + (float) ($orderReturn->processing_fee ?? 0), 2);

                if ($refundedVal > 0) {
                    $settlementSummary = 'Refunded $' . number_format($refundedVal, 2);
                } elseif ($additionalPaidVal > 0) {
                    $settlementSummary = 'Collected $' . number_format($totalAdditionalWithFee, 2);
                } else {
                    $settlementSummary = 'Even Exchange ($0.00)';
                }

                app_Notify()->sendNotification('key_pos_return_processed', [
                    '{return_no}'              => (string) $orderReturn->return_no,
                    '{order_no}'               => sprintf('%04d', $orderReturn->order_id),
                    '{return_type}'            => $orderReturn->return_type === 'exchange' ? 'Exchange' : 'Return & Refund',
                    '{processed_by}'           => $orderReturn->processedByUser->name ?? (auth()->user()->name ?? 'Encore Custom Staff'),
                    '{returned_items_count}'   => (string) $orderReturn->items->sum('quantity'),
                    '{return_credit_total}'    => number_format((float) ($orderReturn->return_credit_total ?? 0), 2),
                    '{exchange_total}'         => number_format((float) ($orderReturn->exchange_total ?? 0), 2),
                    '{refunded_amount}'        => number_format($refundedVal, 2),
                    '{additional_paid_amount}' => number_format($additionalPaidVal, 2),
                    '{settlement_method}'      => strtoupper(str_replace('_', ' ', (string) ($orderReturn->settlement_method ?: 'NONE'))),
                    '{settlement_summary}'     => $settlementSummary,
                    '{net_order_total}'        => number_format((float) ($orderReturn->order ? $orderReturn->order->net_invoice_total : 0), 2),
                    '{notes}'                  => $orderReturn->notes ?? '',
                ], [
                    'order_id'          => $orderReturn->order_id,
                    'inventory_type_id' => $orderReturn->inventory_type_id ?? DailyBalanceService::getPosInventoryTypeId(),
                    'actor_user_id'     => auth()->id(),
                    'category'          => 'pos',
                    'action_url'        => route('posOrder.return.receipt', $orderReturn->id),
                    'meta'              => [
                        'order_return_id' => $orderReturn->id,
                        'return_no'       => $orderReturn->return_no,
                        'return_type'     => $orderReturn->return_type,
                    ],
                ]);
            } catch (\Throwable $notifyEx) {
                Log::error("Failed to send POS return notification for return {$orderReturn->return_no}: " . $notifyEx->getMessage());
            }

            // Send automatic POS Return/Exchange staff alert via Encore email_Notify system
            try {
                email_Notify()->sendEmailFromTemplate('key_email_pos_return_processed', [
                    'orderReturnId' => $orderReturn->id,
                    'additional_to' => email_Notify()->getPosStaffEmails(),
                ]);
            } catch (\Throwable $emailEx) {
                Log::error("Failed to send POS return alert email for return {$orderReturn->return_no}: " . $emailEx->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => $orderReturn->return_type === 'exchange'
                    ? "Exchange {$orderReturn->return_no} completed successfully."
                    : "Return & refund {$orderReturn->return_no} completed successfully.",
                'order_return' => $orderReturn,
                'receipt_url' => route('posOrder.return.receipt', $orderReturn->id),
                'send_ebill_url' => route('posOrder.return.sendEBill', $orderReturn->id),
            ]);
        } catch (\DomainException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process return: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function receipt($returnId)
    {
        $orderReturn = OrderReturn::with([
            'order.orderItems.subProduct',
            'order.orderItems.sizeDetail',
            'order.orderItems.colorDetail',
            'items.subProduct',
            'items.sizeDetail',
            'items.colorDetail',
            'exchangeOrderItems.subProduct',
            'exchangeOrderItems.sizeDetail',
            'exchangeOrderItems.colorDetail',
            'transactions',
            'processedByUser:id,name',
        ])->findOrFail($returnId);

        return view('pages.pos.pos_order.return_receipt', [
            'orderReturn' => $orderReturn,
        ]);
    }

    public function sendEBill(Request $request, $returnId)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $orderReturn = OrderReturn::findOrFail($returnId);

            $sent = email_Notify()->sendEmailFromTemplate('key_email_pos_return_ebill', [
                'orderReturnId' => $orderReturn->id,
                'additional_to' => [$request->email],
            ]);

            if (!$sent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send Return E-Bill email. Please check email template & mail configuration.',
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Return E-Bill sent successfully to ' . $request->email . '.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error("Failed to send POS Return E-Bill for return ID {$returnId}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
