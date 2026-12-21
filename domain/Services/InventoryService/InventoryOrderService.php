<?php

namespace domain\Services\InventoryService;

use App\Models\InventoryOrder;
use App\Models\InventoryOrderItem;
use App\Models\InventoryAddedOrder;
use App\Models\EcOrder;
use App\Models\EcOrderItem;
use App\Models\EcOrderItemDetail;
use App\Models\MasterStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryOrderService
{
    protected $inventory_order;
    protected $inventory_order_item;
    protected $master_stock;
    protected $inventory_note_service;

    public function __construct()
    {
        $this->inventory_order = new InventoryOrder();
        $this->inventory_order_item = new InventoryOrderItem();
        $this->master_stock = new MasterStock();
        $this->inventory_note_service = new InventoryNoteService();
    }

    public function getAllOrders()
    {
        return $this->inventory_order->all();
    }

    public function getPaginatedOrders($request, $limit = 25)
    {
        $orderQry = $this->inventory_order->query()->with([
            'inventoryType',
            'inventoryOrderItems.inventoryType',
            'createdBy',
            'ecOrder',
        ]);

        $user = auth()->user();
        if ($user && $user->canManageAllInventoryTypes()) {
            if (isset($request->inventory_type_id) && $request->inventory_type_id !== '') {
                $filterInvId = (int) $request->inventory_type_id;
                $orderQry->where(function ($q) use ($filterInvId) {
                    $q->where('inventory_type_id', $filterInvId)
                      ->orWhereHas('inventoryOrderItems', function ($iq) use ($filterInvId) {
                          $iq->where('inventory_type_id', $filterInvId);
                      });
                });
            }
        } elseif ($user) {
            $allowedIds = $user->getInventoryTypeIds();
            if (isset($request->inventory_type_id) && $request->inventory_type_id !== '' && in_array((int) $request->inventory_type_id, $allowedIds, true)) {
                $filterInvId = (int) $request->inventory_type_id;
                $orderQry->where(function ($q) use ($filterInvId) {
                    $q->where('inventory_type_id', $filterInvId)
                      ->orWhereHas('inventoryOrderItems', function ($iq) use ($filterInvId) {
                          $iq->where('inventory_type_id', $filterInvId);
                      });
                });
            } else {
                $scopedIds = !empty($allowedIds) ? $allowedIds : [-1];
                $orderQry->where(function ($q) use ($scopedIds) {
                    $q->whereIn('inventory_type_id', $scopedIds)
                      ->orWhereHas('inventoryOrderItems', function ($iq) use ($scopedIds) {
                          $iq->whereIn('inventory_type_id', $scopedIds);
                      });
                });
            }
        }

        if (isset($request->type) && $request->type !== '' && $request->type !== 'all') {
            $orderQry->where('type', $request->type);
        }

        if (isset($request->status) && $request->status !== '') {
            $orderQry->where('status', $request->status);
        }

        if (isset($request->start_date) && $request->start_date !== '') {
            $orderQry->whereDate('created_at', '>=', $request->start_date);
        }

        if (isset($request->end_date) && $request->end_date !== '') {
            $orderQry->whereDate('created_at', '<=', $request->end_date);
        }

        if (isset($request->search_input) && $request->search_input !== '') {
            $search = $request->search_input;
            $orderQry->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%" . ltrim($search, '#') . "%");
                
                $query->orWhereHas('createdBy', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $orders = $orderQry->orderBy('created_at', 'desc')->paginate($limit)->withQueryString();
        return $orders;
    }

    public function getOrderById($id)
    {
        return $this->inventory_order->with(['inventoryType', 'createdBy', 'ecOrder', 'inventoryOrderItems.product.subProducts', 'inventoryOrderItems.inventoryType'])->find($id);
    }

    public function getOrderItemsByOrderId($id)
    {
        return $this->inventory_order_item->where('inventory_order_id', $id)
            ->with(['product.subProducts', 'subProduct', 'size', 'color', 'inventoryType'])
            ->get();
    }

    public function getNoColorOrderItemsByOrderId($id)
    {
        return $this->inventory_order_item->where('inventory_order_id', $id)
            ->whereNull('color_master_id')
            ->get();
    }

    public function getOrderItemDetailsByItemId($id)
    {

    }

    public function storeOrder($data)
    {
        return $this->inventory_order->create($data);
    }

    public function updateOrder($data, $id)
    {
        try {
            DB::beginTransaction();
            $order = $this->getOrderById($id);
            if ($order) {
                $order->update([
                    'description' => $data['description'] ?? null,
                    'inventory_type_id' => $data['inventory_type_id'] ?? $order->inventory_type_id
                ]);

                if ($order->type == 2) {
                    // Custom order update logic

                    // 1. Delete items that were removed
                    if (isset($data['deleted_items']) && is_array($data['deleted_items'])) {
                        foreach ($data['deleted_items'] as $deletedItemId) {
                            $orderItem = $this->inventory_order_item->where('inventory_order_id', $id)->find($deletedItemId);
                            if ($orderItem) {
                                $orderItem->delete();
                            }
                        }
                    }

                    // 2. Update existing items
                    if (isset($data['items']) && is_array($data['items'])) {
                        foreach ($data['items'] as $item) {
                            $orderItem = $this->inventory_order_item->where('inventory_order_id', $id)->find($item['id']);
                            if ($orderItem) {
                                $orderItem->update([
                                    'product_id' => $item['product_id'],
                                    'sub_product_id' => $item['sub_product_id'],
                                    'size_id' => $item['size_id'],
                                    'color_master_id' => $item['color_master_id'] ?? null,
                                    'qty' => $item['qty'],
                                    'unit_price' => $item['unit_price'],
                                    'inventory_type_id' => $data['inventory_type_id'] ?? $order->inventory_type_id,
                                ]);
                            }
                        }
                    }

                    // 3. Create new items
                    if (isset($data['new_items']) && is_array($data['new_items'])) {
                        foreach ($data['new_items'] as $newItem) {
                            $this->inventory_order_item->create([
                                'inventory_order_id' => $order->id,
                                'product_id' => $newItem['product_id'],
                                'sub_product_id' => $newItem['sub_product_id'],
                                'size_id' => $newItem['size_id'],
                                'color_master_id' => $newItem['color_master_id'] ?? null,
                                'inventory_type_id' => $data['inventory_type_id'] ?? $order->inventory_type_id,
                                'qty' => $newItem['qty'],
                                'unit_price' => $newItem['unit_price'],
                                'created_by' => auth()->id(),
                            ]);
                        }
                    }
                } else {
                    // System order update logic (item-wise color, inventory type, and quantity splits)
                    $existingItemsById = $this->inventory_order_item
                        ->where('inventory_order_id', $id)
                        ->get()
                        ->keyBy('id');

                    $originalQtyById = [];
                    foreach ($existingItemsById as $existingId => $existingItem) {
                        $originalQtyById[(int) $existingId] = (int) $existingItem->qty;
                    }

                    $submittedQtyBySourceId = [];
                    $primaryInventoryTypeId = null;

                    if (isset($data['items']) && is_array($data['items'])) {
                        // First pass: validate split quantities against original item quantities
                        foreach ($data['items'] as $item) {
                            $itemId = !empty($item['id']) ? (int) $item['id'] : null;
                            $sourceId = !empty($item['source_item_id']) ? (int) $item['source_item_id'] : $itemId;

                            if (!$sourceId || !$existingItemsById->has($sourceId)) {
                                throw new \RuntimeException('Invalid order item reference in update request.');
                            }

                            if (isset($item['qty']) && $item['qty'] !== '') {
                                $qty = (int) $item['qty'];
                                if ($qty < 1) {
                                    throw new \RuntimeException("Quantity must be at least 1 for item #{$sourceId}.");
                                }
                                $submittedQtyBySourceId[$sourceId] = ($submittedQtyBySourceId[$sourceId] ?? 0) + $qty;
                                if ($submittedQtyBySourceId[$sourceId] > $originalQtyById[$sourceId]) {
                                    throw new \RuntimeException("Total split quantity ({$submittedQtyBySourceId[$sourceId]}) exceeds the maximum quantity ({$originalQtyById[$sourceId]}) for item #{$sourceId}.");
                                }
                            }
                        }

                        // Second pass: update existing items and insert newly split duplicate items
                        foreach ($data['items'] as $item) {
                            $itemId = !empty($item['id']) ? (int) $item['id'] : null;
                            $sourceId = !empty($item['source_item_id']) ? (int) $item['source_item_id'] : $itemId;
                            $sourceItem = $existingItemsById->get($sourceId);

                            $itemInvTypeId = (isset($item['inventory_type_id']) && $item['inventory_type_id'] !== '')
                                ? (int) $item['inventory_type_id']
                                : (int) $sourceItem->inventory_type_id;

                            if ($primaryInventoryTypeId === null) {
                                $primaryInventoryTypeId = $itemInvTypeId;
                            }

                            if ($itemId && $existingItemsById->has($itemId)) {
                                $orderItem = $existingItemsById->get($itemId);
                                $updatePayload = [
                                    'color_master_id'   => $item['color_master_id'] ?? null,
                                    'inventory_type_id' => $itemInvTypeId,
                                ];
                                if (isset($item['qty']) && $item['qty'] !== '') {
                                    $updatePayload['qty'] = (int) $item['qty'];
                                }
                                $orderItem->update($updatePayload);
                            } elseif ($sourceItem) {
                                $this->inventory_order_item->create([
                                    'inventory_order_id' => $order->id,
                                    'product_id'         => $sourceItem->product_id,
                                    'sub_product_id'     => $sourceItem->sub_product_id,
                                    'size_id'            => $sourceItem->size_id,
                                    'color_master_id'    => $item['color_master_id'] ?? null,
                                    'inventory_type_id'  => $itemInvTypeId,
                                    'qty'                => (int) ($item['qty'] ?? 1),
                                    'unit_price'         => $sourceItem->unit_price,
                                    'created_by'         => auth()->id(),
                                ]);
                            }
                        }
                    }

                    if ($primaryInventoryTypeId !== null && empty($data['inventory_type_id'])) {
                        $order->update(['inventory_type_id' => $primaryInventoryTypeId]);
                    }
                }
            }
            DB::commit();
            return $order;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function destroyOrder($id)
    {
        $order = $this->getOrderById($id);
        if ($order) {
            $order->delete();
        }
    }

    // System Inventory Order Methods
    public function getSystemInventoryAddedOrders($request, $limit = 25)
    {
        $query = InventoryAddedOrder::where('status', 1)
            ->with(['ecOrder', 'inventoryType', 'items.inventoryType', 'sentBy', 'respondedBy']);

        $user = auth()->user();
        if ($user && !$user->canManageAllInventoryTypes()) {
            $allowedIds = $user->getInventoryTypeIds();
            $scopedIds = !empty($allowedIds) ? $allowedIds : [-1];
            $query->where(function ($q) use ($scopedIds) {
                $q->whereIn('inventory_type_id', $scopedIds)
                  ->orWhereIn('inventory_id', $scopedIds)
                  ->orWhereHas('items', function ($iq) use ($scopedIds) {
                      $iq->whereIn('inventory_type_id', $scopedIds);
                  });
            });
        }

        $inventoryAddedOrder = $query->orderBy('created_at', 'desc')->paginate($limit);
        return $inventoryAddedOrder;
    }

    public function getEcOrderById($id)
    {
        return EcOrder::with('orderItems')->find($id);
    }

    public function getEcOrderItemsByOrderId($id)
    {
        return EcOrderItem::where('order_id', $id)
            ->with(['ecOrderItemDetails.size', 'product', 'subProduct.retailPrice', 'size', 'color'])
            ->get();
    }

    public function getEcOrderItemDetailsByItemId($id)
    {
        return EcOrderItemDetail::where('order_item_id', $id)
            ->with(['size'])
            ->where(function($qr){
                $qr->where('qty', '>', 0)
                ->orWhere('blanks', '>', 0);
            })
            ->get();
    }

    public function acceptSystemOrder($data)
    {
        try {
            DB::beginTransaction();

            // Create inventory order
            $inventoryOrder = $this->inventory_order->create([
                'inventory_type_id' => $data['inventory_type_id'],
                'type' => 1, // System
                'ec_order_id' => $data['ec_order_id'],
                'description' => $data['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $orderItems = $this->getEcOrderItemsByOrderId($data['ec_order_id']);
            // Create inventory order items from EC order items
            if (isset($orderItems) && count($orderItems) > 0) {
                foreach ($orderItems as $item) {
                    foreach ($item->ecOrderItemDetails as $itemDetail) {
                        $qty = 0;
                        if($itemDetail->qty > 0){
                            $qty = $itemDetail->qty;
                        } else if($itemDetail->blanks > 0){
                            $qty = $itemDetail->blanks;
                        }
                        $this->inventory_order_item->create([
                            'inventory_order_id' => $inventoryOrder->id,
                            'product_id' => $item->product_id,
                            'sub_product_id' => $item->subProduct->id,
                            'size_id' => $itemDetail->size_id,
                            'inventory_type_id' => $data['inventory_type_id'],
                            'qty' => $qty,
                            'unit_price' => $item->subProduct->retailPrice->price ?? '0.00',
                            'created_by' => auth()->id(),
                        ]);

                        // $masterStock = $this->master_stock->where('product_id', $item->product_id)->where('sub_product_id', $item->subProduct->id)->where('size_id', $itemDetail->size_id)->where('inventory_type_id', $data['inventory_type_id'])->first();
                        // if($masterStock){
                        //     $masterStock->update([
                        //         'stock_qty' => $masterStock->stock_qty + $qty,
                        //     ]);
                        // } else {
                        //     $this->master_stock->create([
                        //         'product_id' => $item->product_id,
                        //         'sub_product_id' => $item->subProduct->id,
                        //         'size_id' => $itemDetail->size_id,
                        //         'inventory_type_id' => $data['inventory_type_id'],
                        //         'stock_qty' => $qty,
                        //         'unit_price' => $item->subProduct->retailPrice->price ?? '0.00',
                        //     ]);
                        // }
                    }
                }
            }

            // Update inventory_added_order status
            $inventoryAddedOrder = InventoryAddedOrder::where('order_id', $data['ec_order_id'])
                ->where('status', 1)
                ->first();

            if ($inventoryAddedOrder) {
                $inventoryAddedOrder->update([
                    'status' => 2, // Accepted
                    'responded_by' => auth()->id(),
                ]);
            }
            DB::commit();
            return $inventoryOrder;

        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

    }

    public function rejectSystemOrder($ecOrderId, $reason = null)
    {
        $inventoryAddedOrder = InventoryAddedOrder::where('order_id', $ecOrderId)
            ->where('status', 1)
            ->first();

        if ($inventoryAddedOrder) {
            $inventoryAddedOrder->update([
                'status' => 0, // Rejected
                'responded_by' => auth()->id(),
            ]);
        }

        return $inventoryAddedOrder;
    }

    // Custom Inventory Order Methods
    public function storeCustomOrder($data)
    {
        try {
            DB::beginTransaction();
            // Create inventory order
            $inventoryOrder = $this->inventory_order->create([
                'inventory_type_id' => $data['inventory_type_id'],
                'type' => 2, // Custom
                'ec_order_id' => null,
                'description' => $data['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Create inventory order items
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $this->inventory_order_item->create([
                        'inventory_order_id' => $inventoryOrder->id,
                        'product_id' => $item['product_id'],
                        'sub_product_id' => $item['sub_product_id'],
                        'size_id' => $item['size_id'],
                        'color_master_id' => $item['color_master_id'],
                        'inventory_type_id' => $data['inventory_type_id'],
                        'qty' => $item['qty'],
                        'unit_price' => $item['unit_price'],
                        'created_by' => auth()->id(),
                    ]);

                    // $masterStock = $this->master_stock->where('product_id', $item['product_id'])->where('sub_product_id', $item['sub_product_id'])->where('size_id', $item['size_id'])->where('inventory_type_id', $data['inventory_type_id'])->first();
                    // if($masterStock){
                    //     $masterStock->update([
                    //         'stock_qty' => $masterStock->stock_qty + $item['qty'],
                    //     ]);
                    // } else {
                    //     $this->master_stock->create([
                    //         'product_id' => $item['product_id'],
                    //         'sub_product_id' => $item['sub_product_id'],
                    //         'size_id' => $item['size_id'],
                    //         'color_master_id' => $item['color_master_id'],
                    //         'inventory_type_id' => $data['inventory_type_id'],
                    //         'stock_qty' => $item['qty'],
                    //         'unit_price' => $item['unit_price'],
                    //     ]);
                    // }
                }
            }

            DB::commit();
            return $inventoryOrder;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

    }

    public function addToStock($id)
    {
        try {
            DB::beginTransaction();
            $inventoryTransferId = $this->inventory_note_service->getTransactionTypeId('inventory_order_in');
            $inventoryOrder = $this->inventory_order->find($id);
            if ($inventoryOrder) {
                $inventoryOrderItems = $this->inventory_order_item->where('inventory_order_id', $id)->get();
                foreach ($inventoryOrderItems as $item) {
                    $masterStockQry = $this->master_stock
                        ->where('product_id', $item->product_id)
                        ->where('sub_product_id', $item->sub_product_id)
                        ->where('size_id', $item->size_id)
                        ->where('inventory_type_id', $item->inventory_type_id);

                    if (isset($item->color_master_id)) {
                        $masterStockQry->where('color_master_id', $item->color_master_id);
                    } else {
                        $masterStockQry->whereNull('color_master_id');
                    }

                    $masterStock = $masterStockQry->first();
                    $qty = (int) ($item->qty ?? 0);

                    if ($masterStock) {
                        $fromStockQty = (int) ($masterStock->stock_qty ?? 0);

                        $masterStock->update([
                            'stock_qty' => $fromStockQty + $qty,
                        ]);
                    } else {
                        $fromStockQty = 0;

                        $masterStock = $this->master_stock->create([
                            'product_id' => $item->product_id,
                            'sub_product_id' => $item->sub_product_id,
                            'size_id' => $item->size_id,
                            'color_master_id' => $item->color_master_id,
                            'inventory_type_id' => $item->inventory_type_id,
                            'stock_qty' => $qty,
                            'unit_price' => $item->unit_price,
                        ]);
                    }

                    $this->inventory_note_service->logTransaction(
                        $inventoryTransferId,
                        $masterStock,
                        $fromStockQty,
                        (int) $masterStock->stock_qty,
                        $qty,
                        $inventoryOrder->id,
                        'inventory_orders'
                    );
                }
                $inventoryOrder->update(['status' => 1]);
            }

            DB::commit();
            return $inventoryOrder;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function acceptSystemOrderWithColor($data)
    {
        try {
            DB::beginTransaction();

            $fallbackInventoryTypeId = isset($data['inventory_type_id']) && $data['inventory_type_id'] !== ''
                ? (int) $data['inventory_type_id']
                : null;

            $inventoryAddedOrder = InventoryAddedOrder::with('items')
                ->where('order_id', $data['ec_order_id'])
                ->where('status', 1)
                ->first();

            $sentItemInventoryTypeMap = [];
            if ($inventoryAddedOrder && $inventoryAddedOrder->items) {
                foreach ($inventoryAddedOrder->items as $addedItem) {
                    $sentItemInventoryTypeMap[(int) $addedItem->order_item_id] = (int) $addedItem->inventory_type_id;
                }
            }

            $orderItems = $this->getEcOrderItemsByOrderId($data['ec_order_id']);
            $orderItemsById = $orderItems->keyBy('id');

            // Build detail max-qty lookup to enforce quantity bounds server-side
            $detailMaxQtyMap = [];
            $detailSizeMap = [];
            foreach ($orderItems as $ecItem) {
                foreach ($ecItem->ecOrderItemDetails as $detail) {
                    $detailQty = $detail->qty > 0 ? (int) $detail->qty : (int) $detail->blanks;
                    $detailMaxQtyMap[(int) $detail->id] = $detailQty;
                    $detailSizeMap[(int) $detail->id] = (int) $detail->size_id;
                }
            }

            $submittedItems = isset($data['items']) && is_array($data['items']) ? array_values($data['items']) : [];
            $hasExplicitSplitRows = !empty($submittedItems) && isset($submittedItems[0]['qty']) && isset($submittedItems[0]['size_id']);

            if ($hasExplicitSplitRows) {
                $detailSubmittedTotals = [];
                $rowsToInsert = [];
                $primaryInventoryTypeId = null;

                foreach ($submittedItems as $submittedRow) {
                    $itemId = (int) ($submittedRow['id'] ?? 0);
                    $ecItem = $orderItemsById->get($itemId);
                    if (!$ecItem) {
                        throw new \RuntimeException("Order item #{$itemId} does not belong to this order.");
                    }

                    $qty = (int) ($submittedRow['qty'] ?? 0);
                    if ($qty < 1) {
                        throw new \RuntimeException("Quantity must be at least 1 for order item #{$itemId}.");
                    }

                    $detailId = isset($submittedRow['detail_id']) && $submittedRow['detail_id'] !== ''
                        ? (int) $submittedRow['detail_id']
                        : null;

                    $sizeId = (int) ($submittedRow['size_id'] ?? ($detailId ? ($detailSizeMap[$detailId] ?? 0) : 0));
                    if ($sizeId <= 0) {
                        throw new \RuntimeException("Size is required for order item #{$itemId}.");
                    }

                    if ($detailId !== null && isset($detailMaxQtyMap[$detailId])) {
                        $detailSubmittedTotals[$detailId] = ($detailSubmittedTotals[$detailId] ?? 0) + $qty;
                        if ($detailSubmittedTotals[$detailId] > $detailMaxQtyMap[$detailId]) {
                            throw new \RuntimeException("Total split quantity ({$detailSubmittedTotals[$detailId]}) exceeds the maximum quantity ({$detailMaxQtyMap[$detailId]}) for item detail #{$detailId}.");
                        }
                    }

                    $inventoryTypeId = (isset($submittedRow['inventory_type_id']) && $submittedRow['inventory_type_id'] !== '')
                        ? (int) $submittedRow['inventory_type_id']
                        : ($sentItemInventoryTypeMap[$itemId] ?? $fallbackInventoryTypeId ?? ($inventoryAddedOrder->inventory_type_id ?? null));

                    if (!$inventoryTypeId) {
                        throw new \RuntimeException("Inventory type is required for order item #{$itemId}.");
                    }

                    $inventoryTypeId = (int) $inventoryTypeId;
                    if ($primaryInventoryTypeId === null) {
                        $primaryInventoryTypeId = $inventoryTypeId;
                    }

                    $rowsToInsert[] = [
                        'ec_item'           => $ecItem,
                        'size_id'           => $sizeId,
                        'color_master_id'   => $submittedRow['color_master_id'] ?? null,
                        'inventory_type_id' => $inventoryTypeId,
                        'qty'               => $qty,
                    ];
                }

                if (empty($rowsToInsert)) {
                    throw new \RuntimeException('No order items found to add to inventory.');
                }

                $inventoryOrder = $this->inventory_order->create([
                    'inventory_type_id' => $primaryInventoryTypeId,
                    'type' => 1, // System
                    'ec_order_id' => $data['ec_order_id'],
                    'description' => $data['description'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                foreach ($rowsToInsert as $row) {
                    $ecItem = $row['ec_item'];
                    $this->inventory_order_item->create([
                        'inventory_order_id' => $inventoryOrder->id,
                        'product_id' => $ecItem->product_id,
                        'sub_product_id' => $ecItem->subProduct->id ?? $ecItem->sub_product_id,
                        'size_id' => $row['size_id'],
                        'color_master_id' => $row['color_master_id'],
                        'inventory_type_id' => $row['inventory_type_id'],
                        'qty' => $row['qty'],
                        'unit_price' => $ecItem->subProduct->retailPrice->price ?? $ecItem->unit_price ?? '0.00',
                        'created_by' => auth()->id(),
                    ]);
                }
            } else {
                // Legacy fallback: map submitted item colors and inventory types by EC order item ID
                $itemColorMap = [];
                $itemInventoryTypeMap = [];

                foreach ($submittedItems as $submittedItem) {
                    if (isset($submittedItem['id'])) {
                        $itemId = (int) $submittedItem['id'];
                        $itemColorMap[$itemId] = $submittedItem['color_master_id'] ?? null;
                        if (isset($submittedItem['inventory_type_id']) && $submittedItem['inventory_type_id'] !== '') {
                            $itemInventoryTypeMap[$itemId] = (int) $submittedItem['inventory_type_id'];
                        }
                    }
                }

                $resolvedOrderItems = [];
                $primaryInventoryTypeId = null;

                foreach ($orderItems as $item) {
                    $itemId = (int) $item->id;
                    $inventoryTypeId = $itemInventoryTypeMap[$itemId]
                        ?? $sentItemInventoryTypeMap[$itemId]
                        ?? $fallbackInventoryTypeId
                        ?? ($inventoryAddedOrder->inventory_type_id ?? null);

                    if (!$inventoryTypeId) {
                        throw new \RuntimeException("Inventory type is required for order item #{$itemId}.");
                    }

                    $inventoryTypeId = (int) $inventoryTypeId;
                    if ($primaryInventoryTypeId === null) {
                        $primaryInventoryTypeId = $inventoryTypeId;
                    }

                    $resolvedOrderItems[] = [
                        'item'              => $item,
                        'inventory_type_id' => $inventoryTypeId,
                    ];
                }

                if (empty($resolvedOrderItems)) {
                    throw new \RuntimeException('No order items found to add to inventory.');
                }

                $inventoryOrder = $this->inventory_order->create([
                    'inventory_type_id' => $primaryInventoryTypeId,
                    'type' => 1, // System
                    'ec_order_id' => $data['ec_order_id'],
                    'description' => $data['description'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                foreach ($resolvedOrderItems as $entry) {
                    $item = $entry['item'];
                    $inventoryTypeId = $entry['inventory_type_id'];
                    $colorMasterId = $itemColorMap[(int) $item->id] ?? $item->color_master_id ?? null;

                    foreach ($item->ecOrderItemDetails as $itemDetail) {
                        $qty = 0;
                        if ($itemDetail->qty > 0) {
                            $qty = $itemDetail->qty;
                        } else if ($itemDetail->blanks > 0) {
                            $qty = $itemDetail->blanks;
                        }

                        $this->inventory_order_item->create([
                            'inventory_order_id' => $inventoryOrder->id,
                            'product_id' => $item->product_id,
                            'sub_product_id' => $item->subProduct->id ?? $item->sub_product_id,
                            'size_id' => $itemDetail->size_id,
                            'color_master_id' => $colorMasterId,
                            'inventory_type_id' => $inventoryTypeId,
                            'qty' => $qty,
                            'unit_price' => $item->subProduct->retailPrice->price ?? '0.00',
                            'created_by' => auth()->id(),
                        ]);
                    }
                }
            }

            if ($inventoryAddedOrder) {
                $inventoryAddedOrder->update([
                    'status' => 2, // Accepted
                    'responded_by' => auth()->id(),
                ]);
            }

            DB::commit();
            return $inventoryOrder;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function addSystemOrderToStock($id)
    {
        try {
            DB::beginTransaction();
            $inventoryTransferId = $this->inventory_note_service->getTransactionTypeId('inventory_order_in');
            $inventoryOrder = $this->inventory_order->find($id);
            if ($inventoryOrder) {
                $inventoryOrderItems = $this->inventory_order_item->where('inventory_order_id', $id)->get();
                foreach ($inventoryOrderItems as $item) {
                    $masterStockQry = $this->master_stock
                        ->where('product_id', $item->product_id)
                        ->where('sub_product_id', $item->sub_product_id)
                        ->where('size_id', $item->size_id)
                        ->where('inventory_type_id', $item->inventory_type_id);

                    if (isset($item->color_master_id)) {
                        $masterStockQry->where('color_master_id', $item->color_master_id);
                    } else {
                        $masterStockQry->whereNull('color_master_id');
                    }

                    $masterStock = $masterStockQry->first();
                    $qty = (int)($item->qty ?? 0);

                    if ($masterStock) {
                        $fromStockQty = (int)($masterStock->stock_qty ?? 0);

                        $masterStock->update([
                            'stock_qty' => $fromStockQty + $qty,
                        ]);
                    } else {
                        $fromStockQty = 0;

                        $masterStock = $this->master_stock->create([
                            'product_id' => $item->product_id,
                            'sub_product_id' => $item->sub_product_id,
                            'size_id' => $item->size_id,
                            'color_master_id' => $item->color_master_id,
                            'inventory_type_id' => $item->inventory_type_id,
                            'stock_qty' => $qty,
                            'unit_price' => $item->unit_price,
                        ]);
                    }

                    $this->inventory_note_service->logTransaction(
                        $inventoryTransferId,
                        $masterStock,
                        $fromStockQty,
                        (int)$masterStock->stock_qty,
                        $qty,
                        $inventoryOrder->id,
                        'inventory_orders'
                    );
                }

                $inventoryOrder->update(['status' => 1]);
            }

            DB::commit();
            return $inventoryOrder;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}

