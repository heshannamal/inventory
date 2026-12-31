<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ColorMaster;
use App\Models\MasterStock;
use App\Models\SalesChannelSubProduct;
use App\Models\Size;
use App\Models\SubProduct;
use domain\Facades\ProductMasterFacade\ProductMasterFacade;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CartApiController extends Controller
{
    public function getGlobalCartCount(Request $request)
    {
        try {
            $tempId = $request->temp_id;
            $userId = null;
            if(!empty( $request->header('authorization')) && $request->header('x-user-id')){
                $userId = $request->header('x-user-id');
            }

            $cartCount = Cart::where('is_purchased', 0)->where(function($qry) use($tempId, $userId){
                $qry->where('temp_id', $tempId);
                if($userId){
                    $qry->orWhere('user_id', $userId);
                }
            })->count();
            return response()->json([
                'success' => true,
                'cart_count' => $cartCount
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function addToCart(Request $request)
    {
        $tempId = $request->temp_id;
        // $userId = $request->user_id;
        $userId = null;
        if(!empty( $request->header('authorization')) && $request->header('x-user-id')){
            $userId = $request->header('x-user-id');
        }

        $stockInfo = $this->getAvailableStockForRequest($request, (int) $request->product_id, $request->size_id, $request->filled('color_id') ? $request->color_id : null);

        if(!$stockInfo['exists']){
            return response()->json([
                'success' => false,
                'message' => 'Stock not found for selected options'
            ], 400);
        }

        // ❗ Check available qty
        if($stockInfo['stock_qty'] < $request->quantity){
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ], 400);
        }

        // ===============================
        // 🛒 CHECK EXISTING CART ITEM
        // ===============================
        $cartItemsQry = Cart::where('is_purchased', 0);
        $cartItemsQry->where(function($qry) use($tempId, $userId){
            $qry->where('temp_id', $tempId);
            if($userId){
                $qry->orWhere('user_id', $userId);
            }
        });
        $cartItemsQry->where('sub_product_id', $request->product_id)
                ->where('size_id', $request->size_id)
                ->where(function($query) use ($request){
                    if($request->filled('color_id')){
                        $query->where('color_id', $request->color_id);
                    } else {
                        $query->whereNull('color_id');
                    }
                });
        $existing = $cartItemsQry->first();

        if($existing){
            $existing->increment('quantity', $request->quantity);
        } else {
            Cart::create([
                'user_id' => $userId,
                'temp_id' => $tempId,
                'sub_product_id' => $request->product_id,
                'size_id' => $request->size_id,
                'color_id' => $request->color_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'temp_id' => $tempId,
        ]);
    }

    public function updateCartById(Request $request, $id)
    {
        try{
            $tempId = $request->temp_id;
            $userId = null;
            if(!empty( $request->header('authorization')) && $request->header('x-user-id')){
                $userId = $request->header('x-user-id');
            }

            $cartItem = Cart::find($id);

            if(!$cartItem){
                return response()->json([
                    'status' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            // 🔹 Fetch real stock from master_stocks scoped by sales channel's allowed inventory types
            $stockInfo = $this->getAvailableStockForRequest($request, (int) $request->product_id, $request->size_id, $request->color_id ?: null);

            if(!$stockInfo['exists']){
                return response()->json([
                    'success' => false,
                    'message' => 'Stock not found for selected options'
                ], 400);
            }

            // ❗ Check available qty
            if($stockInfo['stock_qty'] < $request->quantity){
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock'
                ], 400);
            }

            // ===============================
            // 🛒 CHECK EXISTING CART ITEM
            // ===============================
            $existingItemsQry = Cart::where('is_purchased', 0)->whereNotIn('id', [$id]);
            $existingItemsQry->where(function($qry) use($tempId, $userId){
                $qry->where('temp_id', $tempId);
                if($userId){
                    $qry->orWhere('user_id', $userId);
                }
            });
            $existingItemsQry->where('sub_product_id', $request->product_id)
                    ->where('size_id', $request->size_id)
                    ->where(function($query) use ($request){
                        if($request->filled('color_id')){
                            $query->where('color_id', $request->color_id);
                        } else {
                            $query->whereNull('color_id');
                        }
                    });
            $existing = $existingItemsQry->first();

            if($existing){
                $existing->increment('quantity', $request->quantity);
                $cartItem->delete();
            } else {
                $cartItem->update([
                    'sub_product_id' => $request->product_id,
                    'size_id' => $request->size_id,
                    'color_id' => $request->color_id,
                    'quantity' => $request->quantity,
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Cart item updated successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function updateCart(Request $request, $id)
    {
        try {
            $cartItem =  Cart::find($id);

            if(!$cartItem){
                return response()->json([
                    'status' => false,
                    'message' => 'Cart item not found'
                ], 404);
            }

            $newQty = intval($request->quantity);
            $oldQty = $cartItem->quantity;

            // 🔹 Fetch real stock from master_stocks scoped by sales channel's allowed inventory types
            $stockInfo = $this->getAvailableStockForRequest($request, (int) $cartItem->sub_product_id, $cartItem->size_id, $cartItem->color_id ?: null);

            if(!$stockInfo['exists']){
                return response()->json([
                    'status' => false,
                    'message' => 'Stock not found'
                ], 400);
            }

            $qtyDiff = $newQty - $oldQty;

            // 🔹 Check availability
            if($qtyDiff > 0 && $newQty > $stockInfo['stock_qty']){
                return response()->json([
                    'status' => false,
                    'message' => $stockInfo['stock_qty'] > 0
                        ? 'Insufficient stock. Max available: '.$stockInfo['stock_qty']
                        : 'Out of stock'
                ], 400);
            }

            $cartItem->quantity = $newQty;
            $cartItem->save();

            return response()->json([
                'status' => true,
                'message' => 'Cart updated successfully'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function globalCartItems(Request $request)
    {
        try{
            $inventoryTypeId = $this->resolveInventoryTypeId($request);

            $tempId = $request->temp_id;
            $userId = null;
            if(!empty( $request->header('authorization')) && $request->header('x-user-id')){
                $userId = $request->header('x-user-id');
            }

            $cartProducts = collect();

            $cartItemsQry = Cart::where('is_purchased', 0)
                                ->where(function($qry) use($tempId, $userId){
                                    $qry->where('temp_id', $tempId);
                                    if($userId){
                                        $qry->orWhere('user_id', $userId);
                                    }
                                });

            $cartItems = $cartItemsQry->get();

            if ($cartItems->isNotEmpty()) {
                $productIds = $cartItems->pluck('sub_product_id')->unique()->toArray();
                $products = SubProduct::whereIn('id', $productIds)->get()->keyBy('id');

                $cartProducts = $cartItems->map(function ($cartItem) use ($products, $inventoryTypeId, $request) {

                    $product = $products->get($cartItem->sub_product_id);
                    if (!$product) return null;

                    $productClone = clone $product;
                    $productClone->cart_qty = $cartItem->quantity ?? 1;

                    // Attach selected size
                    $productClone->selected_size = Size::select('id', 'size_name')
                                                        ->where('id', $cartItem->size_id)
                                                        ->first();

                    // Attach selected color (nullable)
                    $productClone->selected_color = null;
                    if($cartItem->color_id){
                        $productClone->selected_color = ColorMaster::select('id', 'hex')
                                                                    ->where('id', $cartItem->color_id)
                                                                    ->first();
                    }

                    // Get stock for this combination
                    $stockInfo = $this->getAvailableStockForRequest($request, (int) $cartItem->sub_product_id, $cartItem->size_id, $cartItem->color_id ?: null);
                    $productClone->stock_qty = $stockInfo['stock_qty'];
                    $productClone->cart_id = $cartItem->id;
                    ProductMasterFacade::bindProductDisplayDetails([$productClone], $inventoryTypeId);

                    return $productClone;
                })->filter()->values(); // remove nulls and reset keys
            }

            return response()->json([
                'success' => true,
                'cart_items' => $cartProducts,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function getCartitems(Request $request)
    {
        try{
            $inventoryTypeId = $this->resolveInventoryTypeId($request);

            $tempId = null;
            if($request->temp_id){
                $tempId = $request->temp_id;
            }

            $userId = null;
            if(!empty( $request->header('authorization')) && $request->header('x-user-id')){
                $userId = $request->header('x-user-id');
            }

            $cartProducts = collect();

            $cartItemsQry = Cart::where('is_purchased', 0);
            $cartItemsQry->where(function($qry) use($tempId, $userId){
                if($tempId){
                    $qry->where('temp_id', $tempId);
                }
                if($userId){
                    $qry->orWhere('user_id', $userId);
                }
            });
            $cartItems = $cartItemsQry->get();

            if ($cartItems->isNotEmpty()) {
                $productIds = $cartItems->pluck('sub_product_id')->unique()->toArray();
                $products = SubProduct::whereIn('id', $productIds)->get()->keyBy('id');

                $cartProducts = $cartItems->map(function ($cartItem) use ($products, $inventoryTypeId, $request) {
                    $product = $products->get($cartItem->sub_product_id);
                    if (!$product) return null;

                    $productClone = clone $product;
                    $productClone->cart_qty = $cartItem->quantity ?? 1;

                    // Attach selected size
                    $productClone->selected_size = Size::select('id', 'size_name')
                                                    ->where('id', $cartItem->size_id)
                                                    ->first();

                    // Attach selected color (nullable)
                    $productClone->selected_color = null;
                    if($cartItem->color_id){
                        $productClone->selected_color = ColorMaster::select('id', 'hex')
                                                            ->where('id', $cartItem->color_id)
                                                            ->first();
                    }

                    // 🔹 Get available stock for this combination
                    $stockInfo = $this->getAvailableStockForRequest($request, (int) $cartItem->sub_product_id, $cartItem->size_id, $cartItem->color_id ?: null);
                    $productClone->stock_qty = $stockInfo['stock_qty'];
                    $productClone->cart_id = $cartItem->id;
                    // $productClone->inventory_id = $stock->inventory_type_id;
                    // $productClone->inventory_name = $stock->inventoryType->name ?? 'N/A';
                    ProductMasterFacade::bindProductDisplayDetails([$productClone], $inventoryTypeId);

                    return $productClone;
                })->filter();
            }

            return response()->json([
                'success' => true,
                'cart_items' => $cartProducts,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function getCartitemIds()
    {
        try{
            $cartItemIds = Cart::where('is_purchased', 0)
                                ->where(function($qry){
                                    $qry->orWhere('user_id', auth()->user()->id);
                                })->get()->pluck('id');

            return response()->json([
                'success' => true,
                'cart_item_ids' => $cartItemIds,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function getCartitemById($id)
    {
        try{
            $cartItem = Cart::find($id);
            return response()->json([
                'success' => true,
                'cart_item' => $cartItem,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function removeCartItemById($id)
    {
        try {
            $cartItem = Cart::find($id);
            if(!$cartItem){
                return response()->json([
                    'success' => false,
                    'message' => 'Cart item not found',
                ]);
            }
            // Delete the cart item
            $cartItem->delete();

            return response()->json([
                'success' => true,
                'message' => 'Cart item deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    private function resolveSalesChannelId(Request $request): ?int
    {
        if ($request->header('sales-channel-id') && $request->header('sales-channel-id') != null) {
            return (int) $request->header('sales-channel-id');
        }

        return null;
    }

    private function getAvailableStockForRequest(Request $request, int $subProductId, $sizeId, $colorId): array
    {
        $stockQuery = MasterStock::where('sub_product_id', $subProductId)
            ->where('size_id', $sizeId)
            ->where('is_active', 1);

        if ($colorId) {
            $stockQuery->where('color_master_id', $colorId);
        } else {
            $stockQuery->whereNull('color_master_id');
        }

        $salesChannelId = $this->resolveSalesChannelId($request);
        if ($salesChannelId) {
            $allowed = SalesChannelSubProduct::getAllowedForSalesChannel($salesChannelId, $subProductId);
            $stockQuery->whereIn('inventory_type_id', $allowed['inventory_type_ids']);
        } elseif ($inventoryTypeId = $this->resolveInventoryTypeId($request)) {
            $stockQuery->where('inventory_type_id', $inventoryTypeId);
        }

        $stocks = $stockQuery->get(['stock_qty']);

        return [
            'exists' => $stocks->isNotEmpty(),
            'stock_qty' => (int) $stocks->sum('stock_qty'),
        ];
    }

    private function resolveInventoryTypeId(Request $request): ?int
    {
        if ($request->header('inventory-type-id') && $request->header('inventory-type-id') != null) {
            return (int) $request->header('inventory-type-id');
        }

        if ($request->header('inventory_type_id') && $request->header('inventory_type_id') != null) {
            return (int) $request->header('inventory_type_id');
        }

        if ($request->filled('inventory_type_id')) {
            return (int) $request->input('inventory_type_id');
        }

        return null;
    }
}
