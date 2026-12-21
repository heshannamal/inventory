<?php

namespace App\Http\Controllers;

use App\Models\SubProductColor;
use App\Models\SubProductPrice;
use domain\Facades\InventoryFacade\InventoryOrderFacade;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SubProduct;
use App\Models\Size;
use App\Models\ColorMaster;
use App\Models\InventoryAddedOrder;
use App\Models\InventoryOrder;
use App\Models\InventoryType;
use App\Services\EncoreCloudNotificationService;
use App\Traits\InventoryHelper;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use Illuminate\Support\Facades\DB;

class InventoryOrderController extends Controller
{
    use InventoryHelper;

    public function index(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            $user = auth()->user();
            $canManageAllInventory = $user->canManageAllInventoryTypes();
            $inventoryTypes = $user->getAccessibleInventoryTypes();
            $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
            $inventoryOrders = InventoryOrderFacade::getPaginatedOrders($request);
            $inventoryHelper = $this;
            return view('pages.inventory_orders.index', compact(
                'inventoryOrders',
                'inventoryHelper',
                'inventoryTypes',
                'canManageAllInventory',
                'canSelectInventoryType'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function edit($id)
    {
        if (auth()->user()->can('edit inventory orders')) {
            $user = auth()->user();
            $inventoryOrder = InventoryOrderFacade::getOrderById($id);
            if (!$inventoryOrder) {
                return redirect()->route('inventory_orders')->with('error', 'Order not found!');
            }
            if (!$user->canManageAllInventoryTypes()) {
                $allowedIds = $user->getInventoryTypeIds();
                $orderTypeIds = $inventoryOrder->inventoryOrderItems->pluck('inventory_type_id')->push($inventoryOrder->inventory_type_id)->filter()->unique()->all();
                if (empty(array_intersect($allowedIds, $orderTypeIds))) {
                    return redirect()->route('inventory_orders')->with('error', 'You do not have permission to edit orders for this inventory type.');
                }
            }
            $canManageAllInventory = $user->canManageAllInventoryTypes();
            $inventoryTypes = $user->getAccessibleInventoryTypes();
            $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
            $singleInventoryType = !$canSelectInventoryType ? $inventoryTypes->first() : null;
            $colors = ColorMaster::all();
            if($inventoryOrder->type == 1){
                return view('pages.inventory_orders.system.edit', compact(
                    'inventoryOrder',
                    'inventoryTypes',
                    'colors',
                    'canManageAllInventory',
                    'canSelectInventoryType',
                    'singleInventoryType'
                ));
            } else {
                return view('pages.inventory_orders.custom.edit', compact(
                    'inventoryOrder',
                    'inventoryTypes',
                    'colors',
                    'canManageAllInventory',
                    'canSelectInventoryType',
                    'singleInventoryType'
                ));
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->can('edit inventory orders')) {
            try {
                $user = auth()->user();
                $inventoryOrder = InventoryOrderFacade::getOrderById($id);
                if (!$inventoryOrder) {
                    return redirect()->back()->with('error', 'Order not found!');
                }
                if (!$user->canManageAllInventoryTypes()) {
                    $allowedIds = $user->getInventoryTypeIds();
                    $orderTypeIds = $inventoryOrder->inventoryOrderItems->pluck('inventory_type_id')->push($inventoryOrder->inventory_type_id)->filter()->unique()->all();
                    if (empty(array_intersect($allowedIds, $orderTypeIds))) {
                        return redirect()->back()->with('error', 'You do not have permission to update orders for this inventory type.');
                    }
                }

                if ($inventoryOrder->type == 2) {
                    if (!$user->canManageAllInventoryTypes() && !$request->filled('inventory_type_id')) {
                        $request->merge(['inventory_type_id' => $user->getPrimaryInventoryTypeId()]);
                    }
                    $request->validate([
                        'inventory_type_id' => 'required|integer|exists:inventory_types,id',
                        'description' => 'nullable|string|max:1000',
                        'items' => 'nullable|array',
                        'items.*.id' => 'required|integer|exists:inventory_order_items,id',
                        'items.*.product_id' => 'required|integer|min:1',
                        'items.*.sub_product_id' => 'required|integer|min:1',
                        'items.*.size_id' => 'required|integer|min:1',
                        'items.*.qty' => 'required|integer|min:1',
                        'items.*.unit_price' => 'required|numeric|min:0',
                        'new_items' => 'nullable|array',
                        'new_items.*.product_id' => 'required|integer|min:1',
                        'new_items.*.sub_product_id' => 'required|integer|min:1',
                        'new_items.*.size_id' => 'required|integer|min:1',
                        'new_items.*.qty' => 'required|integer|min:1',
                        'new_items.*.unit_price' => 'required|numeric|min:0',
                        'deleted_items' => 'nullable|array',
                        'deleted_items.*' => 'required|integer',
                    ]);

                    if (!$user->canManageAllInventoryTypes() && !$user->hasInventoryType($request->inventory_type_id)) {
                        return redirect()->back()->with('error', 'You do not have permission to assign this inventory type.')->withInput();
                    }
                } else {
                    if (!$user->canManageAllInventoryTypes() && is_array($request->input('items'))) {
                        $primaryInventoryTypeId = $user->getPrimaryInventoryTypeId();
                        $normalizedItems = $request->input('items');
                        foreach ($normalizedItems as $idx => $itemData) {
                            if (empty($itemData['inventory_type_id']) && $primaryInventoryTypeId) {
                                $normalizedItems[$idx]['inventory_type_id'] = $primaryInventoryTypeId;
                            }
                        }
                        $request->merge(['items' => $normalizedItems]);
                    }

                    $request->validate([
                        'description' => 'nullable|string|max:1000',
                        'items' => 'required|array|min:1',
                        'items.*.id' => 'nullable|integer|exists:inventory_order_items,id',
                        'items.*.source_item_id' => 'required_without:items.*.id|nullable|integer|exists:inventory_order_items,id',
                        'items.*.color_master_id' => 'required|integer|exists:mysql2.color_masters,id',
                        'items.*.inventory_type_id' => 'required|integer|exists:inventory_types,id',
                        'items.*.qty' => 'required|integer|min:1',
                    ]);

                    if (!$user->canManageAllInventoryTypes()) {
                        $requestedInventoryTypeIds = array_unique(array_map(
                            function ($item) {
                                return (int) ($item['inventory_type_id'] ?? 0);
                            },
                            $request->input('items', [])
                        ));

                        foreach ($requestedInventoryTypeIds as $invTypeId) {
                            if (!$user->hasInventoryType($invTypeId)) {
                                return redirect()->back()->with('error', 'You do not have permission to assign one or more selected inventory types.')->withInput();
                            }
                        }
                    }
                }

                $inventoryOrder = InventoryOrderFacade::updateOrder($request->all(), $id);
                return redirect()->route('inventory_orders')->with('success', 'Inventory order updated successfully!');
            } catch (\Illuminate\Validation\ValidationException $e) {
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getOrderItemsById($id)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $items = InventoryOrderFacade::getOrderItemsByOrderId($id);
                return response()->json(['status' => 'success', 'data' => $items]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!']);
        }
    }

    public function checkItems($id)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $items = InventoryOrderFacade::getNoColorOrderItemsByOrderId($id);
                if(count($items) > 0){
                    return response()->json(['status' => 'warning', 'title' => count($items).' Items are pending for color selection!' , 'message' => 'Please select color for all items, unless you won\'t be able to proceed!']);
                } else {
                    return response()->json(['status' => 'success', 'message' => 'All items have color!']);
                }
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!']);
        }
    }

    // System Inventory Order Methods
    public function systemCreate(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            $inventoryAddedOrders = InventoryOrderFacade::getSystemInventoryAddedOrders($request);
            return view('pages.inventory_orders.system.create', compact('inventoryAddedOrders'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function systemOrderDetails($id)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $user = auth()->user();
                $ecOrder = InventoryOrderFacade::getEcOrderById($id);
                $orderItems = InventoryOrderFacade::getEcOrderItemsByOrderId($id);
                $canManageAllInventory = $user->canManageAllInventoryTypes();
                $inventoryTypes = $user->getAccessibleInventoryTypes();
                $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
                $singleInventoryType = !$canSelectInventoryType ? $inventoryTypes->first() : null;
                $colors = ColorMaster::all();

                if (!$ecOrder) {
                    return redirect()->route('inventory_orders.system.create')->with('error', 'Order not found!');
                }

                // Get the inventory_added_order for this EC order (only fully sent orders with status = 1 are allowed)
                $inventoryAddedOrder = \App\Models\InventoryAddedOrder::with('items')
                    ->where('order_id', $id)
                    ->where('status', 1)
                    ->first();

                if (!$inventoryAddedOrder) {
                    return redirect()->route('inventory_orders.system.create')
                        ->with('error', 'This order is not ready to be received into inventory yet. All items must be sent to inventory first.');
                }

                $itemInventoryTypeMap = [];
                foreach ($inventoryAddedOrder->items as $addedItem) {
                    $itemInventoryTypeMap[(int) $addedItem->order_item_id] = (int) $addedItem->inventory_type_id;
                }

                // Expand order items by size details so each (product, size, qty) row can be split across colors
                $approveRows = [];
                foreach ($orderItems as $item) {
                    $subProductName = $item->subProduct->product_name ?? 'N/A';
                    $subProductNo = $item->subProduct->sub_product_no ?? '';
                    $weight = ($item->product && $item->product->weight) ? number_format($item->product->weight, 0) : 'N/A';
                    $unitPrice = (float) ($item->unit_price ?? ($item->subProduct->retailPrice->price ?? 0));
                    $defaultInvId = $itemInventoryTypeMap[(int) $item->id]
                        ?? ($inventoryAddedOrder->inventory_type_id ?? ($singleInventoryType->id ?? ''));

                    if ($item->ecOrderItemDetails && $item->ecOrderItemDetails->count() > 0) {
                        foreach ($item->ecOrderItemDetails as $detail) {
                            $detailQty = $detail->qty > 0 ? (int) $detail->qty : (int) $detail->blanks;
                            if ($detailQty <= 0) {
                                continue;
                            }
                            $approveRows[] = [
                                'ec_order_item_id'        => (int) $item->id,
                                'ec_order_item_detail_id' => (int) $detail->id,
                                'size_id'                 => (int) $detail->size_id,
                                'size_name'               => $detail->size->size_name ?? 'N/A',
                                'sub_product_name'        => $subProductName,
                                'sub_product_no'          => $subProductNo,
                                'weight'                  => $weight,
                                'qty'                     => $detailQty,
                                'unit_price'              => $unitPrice,
                                'color_master_id'         => $item->color_master_id,
                                'inventory_type_id'       => $defaultInvId,
                            ];
                        }
                    } elseif (((int) ($item->quantity ?? $item->qty ?? 0)) > 0) {
                        $approveRows[] = [
                            'ec_order_item_id'        => (int) $item->id,
                            'ec_order_item_detail_id' => '',
                            'size_id'                 => (int) ($item->size_id ?? 0),
                            'size_name'               => $item->size->size_name ?? 'N/A',
                            'sub_product_name'        => $subProductName,
                            'sub_product_no'          => $subProductNo,
                            'weight'                  => $weight,
                            'qty'                     => (int) ($item->quantity ?? $item->qty ?? 0),
                            'unit_price'              => $unitPrice,
                            'color_master_id'         => $item->color_master_id,
                            'inventory_type_id'       => $defaultInvId,
                        ];
                    }
                }

                return view('pages.inventory_orders.system.order_details_approve', compact(
                    'ecOrder',
                    'orderItems',
                    'approveRows',
                    'inventoryAddedOrder',
                    'itemInventoryTypeMap',
                    'inventoryTypes',
                    'colors',
                    'canManageAllInventory',
                    'canSelectInventoryType',
                    'singleInventoryType'
                ));
            } catch (\Throwable $th) {
                return redirect()->route('inventory_orders.system.create')->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function systemOrderItemDetails($id)
    {
        try {
            $itemDetails = InventoryOrderFacade::getEcOrderItemDetailsByItemId($id);
            return response()->json(['status' => 'success', 'data' => $itemDetails]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function systemAccept(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $user = auth()->user();

                if (!$user->canManageAllInventoryTypes() && is_array($request->input('items'))) {
                    $primaryInventoryTypeId = $user->getPrimaryInventoryTypeId();
                    $normalizedItems = $request->input('items');
                    foreach ($normalizedItems as $idx => $itemData) {
                        if (empty($itemData['inventory_type_id']) && $primaryInventoryTypeId) {
                            $normalizedItems[$idx]['inventory_type_id'] = $primaryInventoryTypeId;
                        }
                    }
                    $request->merge(['items' => $normalizedItems]);
                }

                $request->validate([
                    'ec_order_id' => 'required|integer',
                    'description' => 'nullable|string|max:1000',
                    'items' => 'required|array|min:1',
                    'items.*.id' => 'required|integer',
                    'items.*.detail_id' => 'nullable|integer',
                    'items.*.size_id' => 'required|integer|min:1',
                    'items.*.color_master_id' => 'required|integer|exists:mysql2.color_masters,id',
                    'items.*.inventory_type_id' => 'required|integer|exists:inventory_types,id',
                    'items.*.qty' => 'required|integer|min:1',
                ]);

                if (!$user->canManageAllInventoryTypes()) {
                    $requestedInventoryTypeIds = array_unique(array_map(
                        function ($item) {
                            return (int) ($item['inventory_type_id'] ?? 0);
                        },
                        $request->input('items', [])
                    ));

                    foreach ($requestedInventoryTypeIds as $invTypeId) {
                        if (!$user->hasInventoryType($invTypeId)) {
                            return redirect()->back()->with('error', 'You do not have permission to accept items for one or more selected inventory types.')->withInput();
                        }
                    }
                }

                $pendingSentOrder = InventoryAddedOrder::where('order_id', (int) $request->ec_order_id)
                    ->where('status', 1)
                    ->first();

                if (!$pendingSentOrder) {
                    return redirect()->route('inventory_orders.system.create')
                        ->with('error', 'This order is not fully sent to inventory and cannot be accepted yet.');
                }

                DB::beginTransaction();

                // Step 1: Create inventory_order and item-wise inventory_order_items with color_master_id & inventory_type_id, and mark EC order accepted
                $inventoryOrder = InventoryOrderFacade::acceptSystemOrderWithColor($request->all());

                // Step 2: Add items to master_stocks (using each item's inventory_type_id), log transactions, and mark inventory_order as in stock
                InventoryOrderFacade::addSystemOrderToStock($inventoryOrder->id);

                DB::commit();

                try {
                    app_Notify()->sendNotification('key_inventory_order_added_to_stock', [
                        '{inventory_order_no}' => str_pad((string) $inventoryOrder->id, 4, '0', STR_PAD_LEFT),
                        '{updated_by}'         => auth()->user()->name ?? 'Staff',
                    ], [
                        'inventory_order_id' => $inventoryOrder->id,
                        'inventory_type_id'  => $inventoryOrder->inventory_type_id ?? null,
                        'actor_user_id'      => auth()->id(),
                        'category'           => 'inventory_order',
                        'action_url'         => route('inventory_orders'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send system inventory order notification: " . $e->getMessage());
                }

                $this->sendInventoryOrderAddedToStockEmail((int) $inventoryOrder->id, 'System');

                try {
                    $inventoryAddedOrder = InventoryAddedOrder::where('order_id', (int) $request->ec_order_id)->first();
                    (new EncoreCloudNotificationService())->notifyInventoryOrderAccepted(
                        (int) $request->ec_order_id,
                        $inventoryOrder,
                        $inventoryAddedOrder,
                        auth()->user()->name ?? 'Inventory Staff'
                    );
                } catch (\Throwable $e) {
                    \Log::error("Failed to send Encore-Cloud accepted inventory order notification: " . $e->getMessage());
                }

                return redirect()->route('inventory_orders')->with('success', 'Inventory order created and added to stock successfully!');
            } catch (\Illuminate\Validation\ValidationException $e) {
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            } catch (\Throwable $th) {
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
                return redirect()->back()->with('error', $th->getMessage())->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function systemReject(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $request->validate([
                    'ec_order_id' => 'required|integer',
                ]);

                $inventoryAddedOrder = InventoryOrderFacade::rejectSystemOrder($request->ec_order_id, $request->reason);

                try {
                    app_Notify()->sendNotification('key_inventory_order_rejected', [
                        '{ec_order_id}' => (string) $request->ec_order_id,
                        '{rejected_by}' => auth()->user()->name ?? 'Staff',
                        '{reason}'      => $request->reason ?: 'No reason provided',
                    ], [
                        'actor_user_id' => auth()->id(),
                        'category'      => 'inventory_order_rejected',
                        'is_urgent'     => 1,
                        'action_url'    => route('inventory_orders'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send inventory order rejected notification: " . $e->getMessage());
                }

                try {
                    $rejectedInvTypeId = $inventoryAddedOrder?->inventory_type_id;
                    $rejectedInvTypeName = $rejectedInvTypeId
                        ? (InventoryType::find($rejectedInvTypeId)?->name ?? 'N/A')
                        : 'N/A';

                    email_Notify()->sendEmailFromTemplate('key_email_inventory_order_rejected', [
                        'ecOrderId'     => (string) $request->ec_order_id,
                        'rejectedBy'    => auth()->user()->name ?? 'Staff',
                        'reason'        => $request->reason ?: 'No reason provided',
                        'inventoryType' => $rejectedInvTypeName,
                        'rejectedAt'    => now()->format('m/d/Y, h:i a'),
                        'actionUrl'     => route('inventory_orders'),
                        'additional_to' => $rejectedInvTypeId
                            ? email_Notify()->getInventoryStaffEmails([(int) $rejectedInvTypeId])
                            : [],
                    ]);
                } catch (\Throwable $emailEx) {
                    \Log::error("Failed to send inventory order rejected email notification: " . $emailEx->getMessage());
                }

                try {
                    (new EncoreCloudNotificationService())->notifyInventoryOrderRejected(
                        (int) $request->ec_order_id,
                        $inventoryAddedOrder,
                        $request->reason,
                        auth()->user()->name ?? 'Inventory Staff'
                    );
                } catch (\Throwable $e) {
                    \Log::error("Failed to send Encore-Cloud rejected inventory order notification: " . $e->getMessage());
                }

                return redirect()->route('inventory_orders.system.create')->with('success', 'Order rejected successfully!');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    // Custom Inventory Order Methods
    public function customCreate()
    {
        if (auth()->user()->can('manage inventory orders')) {
            $user = auth()->user();
            $canManageAllInventory = $user->canManageAllInventoryTypes();
            $inventoryTypes = $user->getAccessibleInventoryTypes();
            $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
            $singleInventoryType = !$canSelectInventoryType ? $inventoryTypes->first() : null;
            return view('pages.inventory_orders.custom.create', compact(
                'inventoryTypes',
                'canManageAllInventory',
                'canSelectInventoryType',
                'singleInventoryType'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function customStore(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $user = auth()->user();
                if (!$user->canManageAllInventoryTypes() && !$request->filled('inventory_type_id')) {
                    $request->merge(['inventory_type_id' => $user->getPrimaryInventoryTypeId()]);
                }

                $action = $request->input('action', 'draft');
                $rules = [
                    'inventory_type_id' => 'required|integer|exists:inventory_types,id',
                    'description' => 'nullable|string|max:1000',
                    'items' => 'required|array|min:1',
                    'items.*.product_id' => 'required|integer|min:1',
                    'items.*.sub_product_id' => 'required|integer|min:1',
                    'items.*.size_id' => 'required|integer|min:1',
                    'items.*.qty' => 'required|integer|min:1',
                    'items.*.unit_price' => 'required|numeric|min:0',
                ];

                if ($action === 'stock') {
                    $rules['items.*.color_master_id'] = 'required|integer|min:1|exists:mysql2.color_masters,id';
                }

                $request->validate($rules);

                if (!$user->canManageAllInventoryTypes() && !$user->hasInventoryType($request->inventory_type_id)) {
                    return redirect()->back()->with('error', 'You do not have permission to create an order for this inventory type.')->withInput();
                }

                if ($action === 'stock') {
                    DB::beginTransaction();

                    // Step 1: Create custom inventory_order and inventory_order_items
                    $inventoryOrder = InventoryOrderFacade::storeCustomOrder($request->all());

                    // Step 2: Add items to master_stocks, log transactions, and mark order as in stock
                    InventoryOrderFacade::addSystemOrderToStock($inventoryOrder->id);

                    DB::commit();

                    try {
                        app_Notify()->sendNotification('key_inventory_order_added_to_stock', [
                            '{inventory_order_no}' => str_pad((string) $inventoryOrder->id, 4, '0', STR_PAD_LEFT),
                            '{updated_by}'         => auth()->user()->name ?? 'Staff',
                        ], [
                            'inventory_order_id' => $inventoryOrder->id,
                            'inventory_type_id'  => $inventoryOrder->inventory_type_id ?? null,
                            'actor_user_id'      => auth()->id(),
                            'category'           => 'inventory_order',
                            'action_url'         => route('inventory_orders'),
                        ]);
                    } catch (\Throwable $e) {
                        \Log::error("Failed to send custom inventory order stock notification: " . $e->getMessage());
                    }

                    $this->sendInventoryOrderAddedToStockEmail((int) $inventoryOrder->id, 'Custom');

                    return redirect()->route('inventory_orders')->with('success', 'Custom inventory order created and added to stock successfully!');
                }

                $inventoryOrder = InventoryOrderFacade::storeCustomOrder($request->all());

                try {
                    app_Notify()->sendNotification('key_inventory_order_created', [
                        '{inventory_order_no}' => str_pad((string) $inventoryOrder->id, 4, '0', STR_PAD_LEFT),
                        '{order_type}'         => 'Custom',
                        '{created_by}'         => auth()->user()->name ?? 'Staff',
                        '{description}'        => $request->input('description') ?: 'No description provided.',
                    ], [
                        'inventory_order_id' => $inventoryOrder->id,
                        'inventory_type_id'  => $inventoryOrder->inventory_type_id ?? null,
                        'actor_user_id'      => auth()->id(),
                        'category'           => 'inventory_order',
                        'action_url'         => route('inventory_orders'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send custom inventory order created notification: " . $e->getMessage());
                }

                try {
                    $createdInvTypeId = $inventoryOrder->inventory_type_id ?? $request->inventory_type_id;
                    $createdInvTypeName = $createdInvTypeId
                        ? (InventoryType::find($createdInvTypeId)?->name ?? 'N/A')
                        : 'N/A';

                    email_Notify()->sendEmailFromTemplate('key_email_inventory_order_created', [
                        'inventoryOrderNo' => str_pad((string) $inventoryOrder->id, 4, '0', STR_PAD_LEFT),
                        'orderType'        => 'Custom',
                        'inventoryType'    => $createdInvTypeName,
                        'itemsCount'       => (string) count($request->input('items', [])),
                        'createdBy'        => auth()->user()->name ?? 'Staff',
                        'description'      => $request->input('description') ?: 'No description provided.',
                        'createdAt'        => now()->format('m/d/Y, h:i a'),
                        'actionUrl'        => route('inventory_orders'),
                        'additional_to'    => $createdInvTypeId
                            ? email_Notify()->getInventoryStaffEmails([(int) $createdInvTypeId])
                            : [],
                    ]);
                } catch (\Throwable $emailEx) {
                    \Log::error("Failed to send custom inventory order created email notification: " . $emailEx->getMessage());
                }

                return redirect()->route('inventory_orders')->with('success', 'Custom inventory order created successfully!');
            } catch (\Illuminate\Validation\ValidationException $e) {
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            } catch (\Throwable $th) {
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
                return redirect()->back()->with('error', $th->getMessage())->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function addToStock($id)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                InventoryOrderFacade::addToStock($id);

                try {
                    app_Notify()->sendNotification('key_inventory_order_added_to_stock', [
                        '{inventory_order_no}' => str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                        '{updated_by}'         => auth()->user()->name ?? 'Staff',
                    ], [
                        'inventory_order_id' => (int) $id,
                        'actor_user_id'      => auth()->id(),
                        'category'           => 'inventory_order',
                        'action_url'         => route('inventory_orders'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send add-to-stock notification: " . $e->getMessage());
                }

                $this->sendInventoryOrderAddedToStockEmail((int) $id);

                return redirect()->back()->with('success', 'Stock Updated With The Inventory Order');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage())->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Send email notification when an inventory order is added to stock.
     */
    private function sendInventoryOrderAddedToStockEmail(int $inventoryOrderId, ?string $defaultOrderType = null): void
    {
        try {
            $order = InventoryOrder::with(['inventoryType', 'inventoryOrderItems.inventoryType'])
                ->find($inventoryOrderId);

            $inventoryTypeIds = [];
            if ($order) {
                foreach ($order->inventoryOrderItems as $item) {
                    if (!empty($item->inventory_type_id)) {
                        $inventoryTypeIds[] = (int) $item->inventory_type_id;
                    }
                }
                if (empty($inventoryTypeIds) && !empty($order->inventory_type_id)) {
                    $inventoryTypeIds[] = (int) $order->inventory_type_id;
                }
            }
            $inventoryTypeIds = array_values(array_unique(array_filter($inventoryTypeIds)));

            $inventoryTypeNames = $order ? implode(', ', $order->unique_inventory_type_names) : '';
            $orderType = $defaultOrderType
                ?: (($order && strtolower((string) $order->type) === 'custom') ? 'Custom' : 'System');
            $itemsCount = $order ? (string) $order->inventoryOrderItems->count() : '0';

            email_Notify()->sendEmailFromTemplate('key_email_inventory_order_added_to_stock', [
                'inventoryOrderNo' => str_pad((string) $inventoryOrderId, 4, '0', STR_PAD_LEFT),
                'orderType'        => $orderType,
                'inventoryType'    => $inventoryTypeNames !== '' ? $inventoryTypeNames : 'N/A',
                'itemsCount'       => $itemsCount,
                'updatedBy'        => auth()->user()->name ?? 'Staff',
                'updatedAt'        => now()->format('m/d/Y, h:i a'),
                'actionUrl'        => route('inventory_orders'),
                'additional_to'    => email_Notify()->getInventoryStaffEmails($inventoryTypeIds),
            ]);
        } catch (\Throwable $emailEx) {
            \Log::error("Failed to send inventory order added-to-stock email notification for order #{$inventoryOrderId}: " . $emailEx->getMessage());
        }
    }

    // API endpoints for Select2 dropdowns
    public function getProducts(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
                $search = $request->get('search', '');
                $query = Product::query();

                if ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('product_no', 'like', "%{$search}%")
                          ->orWhere('product_name', 'like', "%{$search}%");
                    });
                }

                $products = $query->select('id', 'product_no', 'product_name')
                    ->limit(50)
                    ->get()
                    ->map(function($product) {
                        $name = $product->product_name ?? $product->product_no ?? 'N/A';
                        return [
                            'id' => $product->id,
                            'text' => $name . ' (' . $product->product_no . ')'
                        ];
                    });

                return response()->json(['results' => $products]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function getSubProducts(Request $request, $productId)
    {
            try {
                $search = $request->get('search', '');
                $query = SubProduct::select('id', 'sub_product_no', 'product_name')->where('parent_product_id', $productId)->where('active', 1);

                if ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('sub_product_no', 'like', "%{$search}%")
                          ->orWhere('product_name', 'like', "%{$search}%");
                    });
                }

                $subProducts = $query->limit(50)->get()->map(function($subProduct) {
                        $name = $subProduct->product_name ?? $subProduct->sub_product_no ?? 'N/A';
                        return [
                            'id' => $subProduct->id,
                            'text' => $name . ' (' . $subProduct->sub_product_no . ')'
                        ];
                    });

                return response()->json(['results' => $subProducts]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
    }

    public function getSizes(Request $request)
    {
        try {
            $search = $request->get('search', '');
            $query = Size::query();

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('size_name', 'like', "%{$search}%");
                });
            }

            $sizes = $query->select('id', 'size_name')
                ->limit(50)
                ->get()
                ->map(function($size) {
                    $name = $size->size_name ?? 'N/A';
                    return [
                        'id' => $size->id,
                        'text' => $name
                    ];
                });

            return response()->json(['results' => $sizes]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function getColors(Request $request)
    {
        try {
            $search = $request->get('search', '');
            // $subProduct = SubProduct::find($subProductId);
            // $colorMasterIds = SubProductColor::where('sub_product_no', $subProduct->sub_product_no)->pluck('color_master_id');
            $query = ColorMaster::query();

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('pantone_code', 'like', "%{$search}%")
                        ->orWhere('hex', 'like', "%{$search}%");
                });
            }

            $colors = $query->select('id', 'pantone_code', 'hex')
                ->limit(50)
                ->get()
                ->map(function($color) {
                    $name = $color->pantone_code ?? $color->hex ?? 'N/A';
                    return [
                        'id' => $color->id,
                        'text' => $name . ($color->hex ? ' (' . $color->hex . ')' : ''),
                        'hex' => $color->hex
                    ];
                });

            return response()->json(['results' => $colors]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function getUnitPrice($subProductId)
    {
        try {
            $subProduct = SubProduct::find($subProductId);
            $subProductPrice = SubProductPrice::where('sub_product_no', $subProduct->sub_product_no)->where('price_type', 1)->where('active', 1)->first();
            if($subProductPrice){
                return response()->json(['unit_price' => $subProductPrice->price]);
            } else {
                return response()->json(['unit_price' => 0.00]);
            }
        } catch (\Throwable $th) {
            return response()->json(['unit_price' => 0.00]);
        }
    }
}

