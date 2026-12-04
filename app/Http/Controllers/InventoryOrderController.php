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
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            $inventoryOrders = InventoryOrderFacade::getPaginatedOrders($request);
            $inventoryHelper = $this;
            return view('pages.inventory_orders.index', compact('inventoryOrders', 'inventoryHelper', 'inventoryTypes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function edit($id)
    {
        if (auth()->user()->can('edit inventory orders')) {
            $inventoryOrder = InventoryOrderFacade::getOrderById($id);
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            $colors = ColorMaster::all();
            if($inventoryOrder->type == 1){
                return view('pages.inventory_orders.system.edit', compact('inventoryOrder', 'inventoryTypes', 'colors'));
            } else {
                return view('pages.inventory_orders.custom.edit', compact('inventoryOrder', 'inventoryTypes', 'colors'));
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->can('edit inventory orders')) {
            try {
                $inventoryOrder = InventoryOrderFacade::getOrderById($id);
                if (!$inventoryOrder) {
                    return redirect()->back()->with('error', 'Order not found!');
                }

                if ($inventoryOrder->type == 2) {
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
                } else {
                    $request->validate([
                        'description' => 'nullable|string|max:1000',
                        'items' => 'required|array',
                        'items.*.id' => 'required|integer|exists:inventory_order_items,id',
                        'items.*.color_master_id' => 'nullable|integer|exists:mysql2.color_masters,id',
                    ]);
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
                $ecOrder = InventoryOrderFacade::getEcOrderById($id);
                $orderItems = InventoryOrderFacade::getEcOrderItemsByOrderId($id);
                $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
                $colors = ColorMaster::all();

                if (!$ecOrder) {
                    return redirect()->route('inventory_orders.system.create')->with('error', 'Order not found!');
                }

                // Get the inventory_added_order for this EC order
                $inventoryAddedOrder = \App\Models\InventoryAddedOrder::where('order_id', $id)
                    ->where('status', 1)
                    ->first();
                // dd(vars: $orderItems);
                return view('pages.inventory_orders.system.order_details_approve', compact('ecOrder', 'orderItems', 'inventoryAddedOrder', 'inventoryTypes', 'colors'));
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
                $request->validate([
                    'ec_order_id' => 'required|integer',
                    'inventory_type_id' => 'required|integer|exists:inventory_types,id',
                    'description' => 'nullable|string|max:1000',
                    'items' => 'required|array|min:1',
                    'items.*.id' => 'required|integer',
                    'items.*.color_master_id' => 'required|integer|exists:mysql2.color_masters,id',
                ]);

                DB::beginTransaction();

                // Step 1: Create inventory_order and inventory_order_items with color_master_id, and mark EC order accepted
                $inventoryOrder = InventoryOrderFacade::acceptSystemOrderWithColor($request->all());

                // Step 2: Add items to master_stocks, log transactions, and mark inventory_order as in stock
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
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            return view('pages.inventory_orders.custom.create', compact('inventoryTypes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function customStore(Request $request)
    {
        if (auth()->user()->can('manage inventory orders')) {
            try {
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

                return redirect()->back()->with('success', 'Stock Updated With The Inventory Order');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage())->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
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

