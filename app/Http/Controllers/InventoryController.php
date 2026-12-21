<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Traits\BarcodeHelper;
use App\Models\Product;
use App\Models\SubProduct;
use App\Models\SubProductPrice;
use App\Models\MasterStock;
use App\Models\ProductCategory;
use App\Models\ColorMaster;
use App\Models\Size;
use App\Models\SalesChannelSubProduct;
use App\Models\InventoryType;
use App\Models\InventoryTransfer;
use App\Models\InventoryTransferItem;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use domain\Facades\SalesChannelFacade\SalesChannelFacade;

class InventoryController extends Controller
{
    use BarcodeHelper;
    /**
     * Resolve effective inventory type filter for the current user.
     */
    protected function resolveScopedInventoryTypeIds(Request $request): array
    {
        $user = Auth::user();
        $requested = $request->get('inventory_type', '');
        $requestedId = ($requested !== null && $requested !== '' && $requested !== 'all') ? (int) $requested : null;

        if ($user->canManageAllInventoryTypes()) {
            return [
                'allowed' => true,
                'ids' => $requestedId ? [$requestedId] : null,
                'selected_id' => $requestedId,
            ];
        }

        $assignedIds = $user->getInventoryTypeIds();
        if (empty($assignedIds)) {
            return ['allowed' => true, 'ids' => [-1], 'selected_id' => null];
        }

        if ($requestedId !== null) {
            if (!in_array($requestedId, $assignedIds, true)) {
                return ['allowed' => false, 'ids' => [], 'selected_id' => null];
            }
            return ['allowed' => true, 'ids' => [$requestedId], 'selected_id' => $requestedId];
        }

        return [
            'allowed' => true,
            'ids' => $assignedIds,
            'selected_id' => count($assignedIds) === 1 ? $assignedIds[0] : null,
        ];
    }

    public function inventory()
    {
        if (Auth::user()->can('manage inventory')) {
            $user = Auth::user();
            $canManageAllInventory = $user->canManageAllInventoryTypes();
            $inventoryTypes = $user->getAccessibleInventoryTypes();
            $canSelectInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
            $singleInventoryType = !$canSelectInventoryType ? $inventoryTypes->first() : null;
            $transferTargetInventoryTypes = $canManageAllInventory
                ? $inventoryTypes
                : InventoryTypeFacade::getAllActiveTypes();

            return view('pages.inventory.index', compact(
                'inventoryTypes',
                'canManageAllInventory',
                'canSelectInventoryType',
                'singleInventoryType',
                'transferTargetInventoryTypes'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getProducts(Request $request)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $scope = $this->resolveScopedInventoryTypeIds($request);
            if (!$scope['allowed']) {
                return response()->json(['status' => 'error', 'message' => 'You do not have access to this inventory type.'], 403);
            }

            // $filter = $request->get('filter', 'all');
            $search = $request->get('search', '');
            $scopedIds = $scope['ids'];
            $selectedInventoryId = $scope['selected_id'];
            $stockFilter = $request->get('stock_filter', 'in_stock'); // Default to 'in_stock'
            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 10);

            $query = SubProduct::with(['product', 'activeSalesChannelSubProducts.salesChannel'])->where('active', 1);

            // Apply search filter
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('sub_product_no', 'like', "%{$search}%");
                });
            }

            // Get all results first (we need to filter by stock after calculation)
            $allSubProducts = $query->get();

            // Get inventory type model / name lookup
            $inventoryTypeModel = $selectedInventoryId ? InventoryTypeFacade::getTypeById($selectedInventoryId) : null;
            $inventoryTypeNameMap = InventoryType::pluck('name', 'id')->toArray();
            $filteredProducts = [];

            foreach ($allSubProducts as $subProduct) {
                // Calculate total stock
                $totalStock = 0;
                $variantCount = 0;
                $stocks = collect([]);

                $stockQry = MasterStock::where('sub_product_id', $subProduct->id);
                if ($scopedIds !== null) {
                    $stockQry->whereIn('inventory_type_id', $scopedIds);
                }
                $stocks = $stockQry->get();

                foreach ($stocks as $stock) {
                    $totalStock += $stock->stock_qty ?? 0;
                    $variantCount++;
                }

                // Apply stock filter
                if ($stockFilter === 'in_stock' && $totalStock < 1) {
                    continue; // Skip products with no stock
                } elseif ($stockFilter === 'out_of_stock' && $totalStock > 0) {
                    continue; // Skip products with stock
                }
                // If 'all', include all products

                // Get product categories
                $pCategory = '';
                if ($subProduct->product && $subProduct->product->productCategories) {
                    $productCategoryIds = $subProduct->product->productCategories->pluck('product_category_id')->toArray();
                    $uniqueProductCategoryIds = array_unique($productCategoryIds);
                    $productCategories = ProductCategory::whereIn('id', $uniqueProductCategoryIds)->get();
                    foreach($productCategories as $key=>$productCategory)
                    {
                        $pCategory .= $key == 0 ? $productCategory->product_category_name : ', '.$productCategory->product_category_name;
                    }
                }

                // Determine status
                $status = 'draft';
                $statusClass = 'draft_card';

                $defaultImageUrl = asset('assets/img/products/product_no_image.png');
                $front = $subProduct->mockup_img_1 ?: ($subProduct->product?->mockup_img_1);
                $imageUrl = $front ? ec_asset($front) : $defaultImageUrl;

                $salesChannelsArray = [];
                if(isset($subProduct->activeSalesChannelSubProducts) && $subProduct->activeSalesChannelSubProducts->count() > 0){
                    $salesChannels = $subProduct->activeSalesChannelSubProducts->pluck('sales_channel_id')->unique()->toArray();
                    $salesChannelsData = SalesChannelFacade::getChannelsByIds($salesChannels);
                    $salesChannelsArray = $salesChannelsData->map(function($channel) {
                        return [
                            'id' => $channel->id,
                            'name' => $channel->name
                        ];
                    })->toArray();
                }

                $vendorLabel = 'Common';
                if ($inventoryTypeModel) {
                    $vendorLabel = $inventoryTypeModel->name;
                } elseif ($scopedIds !== null && $stocks->count() > 0) {
                    $stockInvNames = $stocks->pluck('inventory_type_id')
                        ->unique()
                        ->map(fn ($id) => $inventoryTypeNameMap[$id] ?? null)
                        ->filter()
                        ->values()
                        ->toArray();
                    if (!empty($stockInvNames)) {
                        $vendorLabel = implode(', ', $stockInvNames);
                    }
                }

                $filteredProducts[] = [
                    'id' => $subProduct->id,
                    'product_name' => $subProduct->product_name ?? 'N/A',
                    'product_no' => $subProduct->sub_product_no ?? $subProduct->id,
                    'sub_product_no' => $subProduct->sub_product_no ?? '',
                    'image' => $imageUrl,
                    'status' => $status,
                    'status_class' => $statusClass,
                    'status_text' => ucfirst($status),
                    'inventory' => $totalStock > 0 ? "{$totalStock} in stock for {$variantCount} variants" : "0 in stock",
                    'inventory_simple' => $totalStock > 0 ? "{$totalStock} in stock" : "0 in stock",
                    'sales_channels' => $salesChannelsArray,
                    'markets' => 5,
                    'category' => $pCategory,
                    'vendor' => $vendorLabel,
                    'last_update' => $stocks->count() > 0 && $stocks->max('updated_at') ? $stocks->max('updated_at')->format('d M Y') : date('d M Y'),
                    'total_stock' => $totalStock, // Store for reference
                    'default_image' => $defaultImageUrl,
                ];
            }

            // Manual pagination
            $total = count($filteredProducts);
            $offset = ($page - 1) * $perPage;
            $paginatedProducts = array_slice($filteredProducts, $offset, $perPage);
            $lastPage = ceil($total / $perPage);

            // Attach retail price and product-only barcode to paginated items
            $subProductNos = collect($paginatedProducts)->pluck('sub_product_no')->filter()->unique()->toArray();
            $pricesBySubProductNo = [];
            if (!empty($subProductNos)) {
                $pricesBySubProductNo = SubProductPrice::whereIn('sub_product_no', $subProductNos)
                    ->where('price_type', 1)
                    ->where('active', 1)
                    ->pluck('price', 'sub_product_no')
                    ->toArray();
            }

            foreach ($paginatedProducts as &$item) {
                $subNo = $item['sub_product_no'] ?? '';
                $item['price'] = isset($pricesBySubProductNo[$subNo]) ? (float) $pricesBySubProductNo[$subNo] : 0.00;
                $item['barcode'] = $this->getBarcodeTextBySubProductNo($subNo, null, null);
            }
            unset($item);

            $productsData = collect($paginatedProducts);

            return response()->json([
                'status' => 'success',
                'data' => $productsData,
                'pagination' => [
                    'current_page' => (int)$page,
                    'last_page' => $lastPage,
                    'per_page' => $perPage,
                    'total' => $total,
                    'from' => $total > 0 ? $offset + 1 : 0,
                    'to' => min($offset + $perPage, $total),
                    'has_more_pages' => $page < $lastPage,
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getSubProductStocks(Request $request, $subProductId)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $scope = $this->resolveScopedInventoryTypeIds($request);
            if (!$scope['allowed']) {
                return response()->json(['status' => 'error', 'message' => 'You do not have access to this inventory type.'], 403);
            }
            $scopedIds = $scope['ids'];

            // Get all master stocks for this sub_product_id and allowed inventory type(s)
            $stockQry = MasterStock::where('sub_product_id', $subProductId);
            if ($scopedIds !== null) {
                $stockQry->whereIn('inventory_type_id', $scopedIds);
            }
            $stocks = $stockQry->get();

            // Group by color_master_id (null values as 'common')
            $groupedStocks = $stocks->groupBy(function($stock) {
                return $stock->color_master_id ?? 'common';
            });

            // Get all unique color IDs (excluding 'common')
            $colorIds = $stocks->pluck('color_master_id')->filter()->unique()->toArray();

            // Fetch all colors at once to avoid N+1 queries
            $colorsData = [];
            if (!empty($colorIds)) {
                $colors = ColorMaster::whereIn('id', $colorIds)->get()->keyBy('id');
                foreach ($colors as $color) {
                    $colorsData[$color->id] = [
                        'name' => $color->pantone_code ?? $color->hex ?? 'N/A',
                        'hex' => $color->hex ?? '#000000',
                    ];
                }
            }

            $variantsData = [];

            foreach ($groupedStocks as $colorId => $colorStocks) {
                $totalStock = $colorStocks->sum('stock_qty');
                $sizeCount = $colorStocks->pluck('size_id')->unique()->count();

                // Get color information
                $colorName = 'Common';
                $colorHex = '#000000';

                if ($colorId !== 'common' && $colorId && isset($colorsData[$colorId])) {
                    $colorName = $colorsData[$colorId]['name'];
                    $colorHex = $colorsData[$colorId]['hex'];
                }

                // Get sizes for this color variant
                $sizeIds = $colorStocks->pluck('size_id')->unique()->toArray();
                $sizesData = Size::whereIn('id', $sizeIds)->get()->keyBy('id');

                $sizes = $colorStocks->map(function($stock) use ($sizesData) {
                    $size = $sizesData->get($stock->size_id);
                    return [
                        'size_id' => $stock->size_id,
                        'size_name' => $size ? $size->size_name : 'N/A',
                        'stock_qty' => $stock->stock_qty,
                        'unit_price' => $stock->unit_price,
                    ];
                });

                $variantsData[] = [
                    'color_id' => $colorId === 'common' ? null : $colorId,
                    'color_name' => $colorName,
                    'color_hex' => $colorHex,
                    'total_stock' => $totalStock,
                    'size_count' => $sizeCount,
                    'sizes' => $sizes,
                    'last_update' => $colorStocks->max('updated_at') ? $colorStocks->max('updated_at')->format('d M Y') : date('d M Y'),
                ];
            }

            return response()->json([
                'status' => 'success',
                'data' => $variantsData
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getSizeVariants(Request $request, $subProductId)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $scope = $this->resolveScopedInventoryTypeIds($request);
            if (!$scope['allowed']) {
                return response()->json(['status' => 'error', 'message' => 'You do not have access to this inventory type.'], 403);
            }
            $scopedIds = $scope['ids'];
            $color_master_id = $request->get('color_master_id', null);

            // Build query for master stocks
            $query = MasterStock::where('sub_product_id', $subProductId);
            if ($scopedIds !== null) {
                $query->whereIn('inventory_type_id', $scopedIds);
            }

            // Filter by color_master_id (null for 'common')
            if ($color_master_id === null || $color_master_id === 'null' || $color_master_id === '') {
                $query->whereNull('color_master_id');
            } else {
                $query->where('color_master_id', $color_master_id);
            }

            $stocks = $query->get();

            $subProduct = SubProduct::find($subProductId);
            $subProductNo = $subProduct ? $subProduct->sub_product_no : '';
            $productName = $subProduct ? ($subProduct->product_name ?? 'N/A') : 'N/A';

            $subProductPrice = $subProductNo ? SubProductPrice::where('sub_product_no', $subProductNo)
                ->where('price_type', 1)
                ->where('active', 1)
                ->first() : null;
            $retailPrice = $subProductPrice ? (float) $subProductPrice->price : 0.00;

            $colorName = 'Common';
            $colorIdParam = 'null';
            if ($color_master_id !== null && $color_master_id !== 'null' && $color_master_id !== '') {
                $color = ColorMaster::find($color_master_id);
                if ($color) {
                    $colorName = $color->pantone_code ?? $color->hex ?? 'N/A';
                }
                $colorIdParam = $color_master_id;
            }

            // Get size IDs
            $sizeIds = $stocks->pluck('size_id')->unique()->toArray();
            $sizesData = Size::whereIn('id', $sizeIds)->get()->keyBy('id');

            // Group by size_id and aggregate data
            $sizeVariants = [];
            $groupedBySize = $stocks->groupBy('size_id');

            foreach ($groupedBySize as $sizeId => $sizeStocks) {
                $size = $sizesData->get($sizeId);
                $totalStock = $sizeStocks->sum('stock_qty');
                $unitPrice = $sizeStocks->first()->unit_price ?? 0;

                $baseCode = $subProductNo ?: 'null';
                $sizeIdParam = $sizeId ?: 'null';
                $barcode = $this->getBarcodeTextBySubProductNo($baseCode, $sizeIdParam, $colorIdParam);

                $sizeVariants[] = [
                    'size_id' => $sizeId,
                    'size_name' => $size ? $size->size_name : 'N/A',
                    'color_name' => $colorName,
                    'product_name' => $productName,
                    'retail_price' => $retailPrice,
                    'barcode' => $barcode,
                    'stock_qty' => $totalStock,
                    'unit_price' => $unitPrice,
                    'last_update' => $sizeStocks->max('updated_at') ? $sizeStocks->max('updated_at')->format('d M Y') : date('d M Y'),
                ];
            }

            // Sort by size name if possible
            usort($sizeVariants, function($a, $b) {
                return strcmp($a['size_name'], $b['size_name']);
            });

            return response()->json([
                'status' => 'success',
                'data' => $sizeVariants
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getSubProductSalesChannels(Request $request, $subProductId)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $subProduct = SubProduct::with('salesChannelSubProducts.salesChannel')->find($subProductId);

            if (!$subProduct) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Sub Product not found'
                ], 404);
            }

            $salesChannels = [];
            if ($subProduct->salesChannelSubProducts && $subProduct->salesChannelSubProducts->count() > 0) {
                foreach ($subProduct->salesChannelSubProducts as $scsp) {
                    if ($scsp->salesChannel) {
                        $salesChannels[] = [
                            'id' => $scsp->salesChannel->id,
                            'name' => $scsp->salesChannel->name,
                            'is_active' => $scsp->is_active,
                            'sales_channel_sub_product_id' => $scsp->id
                        ];
                    }
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => $salesChannels
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function updateSubProductSalesChannels(Request $request, $subProductId)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $subProduct = SubProduct::find($subProductId);

            if (!$subProduct) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Sub Product not found'
                ], 404);
            }

            $salesChannelIds = $request->input('sales_channel_ids', []);

            // Get existing sales channel sub products
            $existing = SalesChannelSubProduct::where('sub_product_id', $subProductId)->get();
            $existingIds = $existing->pluck('sales_channel_id')->toArray();

            // Delete removed sales channels
            $toDelete = array_diff($existingIds, $salesChannelIds);
            if (!empty($toDelete)) {
                SalesChannelSubProduct::where('sub_product_id', $subProductId)
                    ->whereIn('sales_channel_id', $toDelete)
                    ->delete();
            }

            // Add new sales channels
            $toAdd = array_diff($salesChannelIds, $existingIds);
            foreach ($toAdd as $salesChannelId) {
                SalesChannelSubProduct::create([
                    'sub_product_id' => $subProductId,
                    'sales_channel_id' => $salesChannelId,
                    'is_active' => 1
                ]);
            }

            // Get updated sales channels
            $updatedSalesChannels = SalesChannelFacade::getChannelsByIds($salesChannelIds);
            $salesChannelsArray = $updatedSalesChannels->map(function($channel) {
                return [
                    'id' => $channel->id,
                    'name' => $channel->name
                ];
            })->toArray();

            return response()->json([
                'status' => 'success',
                'message' => 'Sales channels updated successfully',
                'data' => $salesChannelsArray
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getAllSalesChannels(Request $request)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $salesChannels = SalesChannelFacade::getAllActiveChannels();
            $channelsArray = $salesChannels->map(function($channel) {
                return [
                    'id' => $channel->id,
                    'name' => $channel->name
                ];
            })->toArray();

            return response()->json([
                'status' => 'success',
                'data' => $channelsArray
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getTransferDetails(Request $request)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $fromInventoryTypeId = (int) $request->input('from_inventory_type_id');
            $selections = $request->input('selections', []);

            if (!$fromInventoryTypeId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'from_inventory_type_id is required'
                ], 422);
            }

            if (!Auth::user()->canManageAllInventoryTypes() && !Auth::user()->hasInventoryType($fromInventoryTypeId)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to transfer items from this inventory type.'
                ], 403);
            }

            if (!is_array($selections) || count($selections) === 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'selections is required'
                ], 422);
            }

            $subProductIds = collect($selections)->pluck('sub_product_id')->filter()->unique()->values()->toArray();
            if (empty($subProductIds)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No valid sub_product_id found in selections'
                ], 422);
            }

            // Build allow maps for filtering
            $allowSubAll = [];
            $allowSubColor = []; // [sub][colorKey] => true
            $allowSubColorSize = []; // [sub][colorKey][size] => true

            foreach ($selections as $sel) {
                $subId = (int)($sel['sub_product_id'] ?? 0);
                if (!$subId) continue;

                $color = $sel['color_master_id'] ?? null;
                $size = $sel['size_id'] ?? null;
                $colorKey = ($color === null || $color === 'null' || $color === '') ? 'null' : (string)(int)$color;

                if ($size !== null && $size !== 'null' && $size !== '') {
                    $sizeId = (int)$size;
                    $allowSubColorSize[$subId][$colorKey][$sizeId] = true;
                } elseif ($color !== null && $color !== 'null' && $color !== '') {
                    $allowSubColor[$subId][$colorKey] = true;
                } else {
                    $allowSubAll[$subId] = true;
                }
            }

            $stocks = MasterStock::whereIn('sub_product_id', $subProductIds)
                ->where('inventory_type_id', $fromInventoryTypeId)
                ->get();

            $filteredStocks = $stocks->filter(function ($stock) use ($allowSubAll, $allowSubColor, $allowSubColorSize) {
                $subId = (int)$stock->sub_product_id;
                $colorKey = $stock->color_master_id === null ? 'null' : (string)(int)$stock->color_master_id;
                $sizeId = (int)$stock->size_id;

                if (isset($allowSubAll[$subId])) return true;
                if (isset($allowSubColorSize[$subId][$colorKey][$sizeId])) return true;
                if (isset($allowSubColor[$subId][$colorKey])) return true;

                return false;
            })->values();

            if ($filteredStocks->count() === 0) {
                return response()->json([
                    'status' => 'success',
                    'data' => []
                ]);
            }

            // Load metadata from mysql2 connection models
            $subProducts = SubProduct::with(['product.productCategories.category'])
                ->whereIn('id', $filteredStocks->pluck('sub_product_id')->unique()->toArray())
                ->get()
                ->keyBy('id');

            $colorIds = $filteredStocks->pluck('color_master_id')->filter()->unique()->toArray();
            $sizeIds = $filteredStocks->pluck('size_id')->filter()->unique()->toArray();

            $colors = !empty($colorIds) ? ColorMaster::whereIn('id', $colorIds)->get()->keyBy('id') : collect([]);
            $sizes = !empty($sizeIds) ? Size::whereIn('id', $sizeIds)->get()->keyBy('id') : collect([]);

            $rows = $filteredStocks->map(function ($stock) use ($subProducts, $colors, $sizes) {
                $sub = $subProducts->get($stock->sub_product_id);
                $product = $sub ? $sub->product : null;

                $categoryNames = '';
                if ($product && $product->productCategories) {
                    $names = $product->productCategories
                        ->map(fn($pc) => $pc->category ? $pc->category->product_category_name : null)
                        ->filter()
                        ->unique()
                        ->values()
                        ->toArray();
                    $categoryNames = implode(', ', $names);
                }

                $colorName = 'Common';
                if ($stock->color_master_id !== null) {
                    $color = $colors->get($stock->color_master_id);
                    if ($color) {
                        $colorName = $color->pantone_code ?? $color->hex ?? 'N/A';
                    }
                }

                $sizeName = 'N/A';
                $size = $sizes->get($stock->size_id);
                if ($size) {
                    $sizeName = $size->size_name ?? 'N/A';
                }

                return [
                    'sub_product_id' => (int)$stock->sub_product_id,
                    'sub_product_no' => $sub->sub_product_no ?? null,
                    'product_name' => $sub->product_name ?? ($product->name ?? 'N/A'),
                    'category' => $categoryNames,
                    'color_master_id' => $stock->color_master_id === null ? null : (int)$stock->color_master_id,
                    'color_name' => $colorName,
                    'size_id' => (int)$stock->size_id,
                    'size_name' => $sizeName,
                    'unit_price' => (float)($stock->unit_price ?? 0),
                    'stock_qty' => (int)($stock->stock_qty ?? 0),
                ];
            })->values();

            return response()->json([
                'status' => 'success',
                'data' => $rows
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function executeTransfer(Request $request)
    {
        if (!Auth::user()->can('manage inventory')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $fromInventoryTypeId = (int) $request->input('from_inventory_type_id');
            $toInventoryTypeId = (int) $request->input('to_inventory_type_id');
            $items = $request->input('items', []);

            if (!$fromInventoryTypeId || !$toInventoryTypeId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'from_inventory_type_id and to_inventory_type_id are required'
                ], 422);
            }
            if ($fromInventoryTypeId === $toInventoryTypeId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Target inventory type must be different from the source'
                ], 422);
            }
            if (!Auth::user()->canManageAllInventoryTypes() && !Auth::user()->hasInventoryType($fromInventoryTypeId)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to transfer items from this inventory type.'
                ], 403);
            }
            if (!is_array($items) || count($items) === 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'items is required'
                ], 422);
            }

            // Validate inventory types exist
            $fromType = InventoryType::find($fromInventoryTypeId);
            $toType = InventoryType::find($toInventoryTypeId);
            if (!$fromType || !$toType) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid inventory type'
                ], 422);
            }

            $userId = Auth::id();

            $result = DB::transaction(function () use ($items, $fromInventoryTypeId, $toInventoryTypeId, $userId) {
                $transfer = InventoryTransfer::create([
                    'from_inventory_type_id' => $fromInventoryTypeId,
                    'to_inventory_type_id' => $toInventoryTypeId,
                    'created_by' => $userId,
                ]);

                $transferOutTypeId = InventoryNoteFacade::getTransactionTypeId('transfer_out');
                $transferInTypeId = InventoryNoteFacade::getTransactionTypeId('transfer_in');

                foreach ($items as $item) {
                    $subProductId = (int)($item['sub_product_id'] ?? 0);
                    $sizeId = (int)($item['size_id'] ?? 0);
                    $qty = (int)($item['transfer_qty'] ?? 0);
                    $color = $item['color_master_id'] ?? null;
                    $colorId = ($color === null || $color === 'null' || $color === '') ? null : (int)$color;

                    if (!$subProductId || !$sizeId || $qty <= 0) {
                        throw new \RuntimeException('Invalid transfer item payload');
                    }

                    $sourceQuery = MasterStock::where('sub_product_id', $subProductId)
                        ->where('size_id', $sizeId)
                        ->where('inventory_type_id', $fromInventoryTypeId);

                    if ($colorId === null) {
                        $sourceQuery->whereNull('color_master_id');
                    } else {
                        $sourceQuery->where('color_master_id', $colorId);
                    }

                    /** @var MasterStock|null $source */
                    $source = $sourceQuery->lockForUpdate()->first();
                    if (!$source) {
                        throw new \RuntimeException("Source stock row not found for sub_product_id {$subProductId}.");
                    }

                    $available = (int)($source->stock_qty ?? 0);
                    if ($qty > $available) {
                        throw new \RuntimeException("Transfer qty exceeds available stock for sub_product_id {$subProductId}.");
                    }

                    $fromStockQty = $available;
                    $source->stock_qty = $available - $qty;
                    $source->save();

                    // Target row: find or create and increment
                    $targetQuery = MasterStock::where('sub_product_id', $subProductId)
                        ->where('size_id', $sizeId)
                        ->where('inventory_type_id', $toInventoryTypeId);

                    if ($colorId === null) {
                        $targetQuery->whereNull('color_master_id');
                    } else {
                        $targetQuery->where('color_master_id', $colorId);
                    }

                    /** @var MasterStock|null $target */
                    $target = $targetQuery->lockForUpdate()->first();
                    if (!$target) {
                        $target = MasterStock::create([
                            'product_id' => $source->product_id,
                            'sub_product_id' => $subProductId,
                            'size_id' => $sizeId,
                            'color_master_id' => $colorId,
                            'inventory_type_id' => $toInventoryTypeId,
                            'stock_qty' => 0,
                            'unit_price' => $source->unit_price ?? 0,
                            'is_active' => 1,
                        ]);
                    }

                    $targetBefore = (int)($target->stock_qty ?? 0);
                    $target->stock_qty = $targetBefore + $qty;
                    // Keep price aligned with source (optional, but usually desired)
                    if ($source->unit_price !== null) {
                        $target->unit_price = $source->unit_price;
                    }
                    $target->save();

                    InventoryTransferItem::create([
                        'inventory_transfer_id' => $transfer->id,
                        'sub_product_id' => $subProductId,
                        'color_master_id' => $colorId,
                        'size_id' => $sizeId,
                        'unit_price' => $source->unit_price ?? 0,
                        'from_stock_qty' => $fromStockQty,
                        'transfer_qty' => $qty,
                    ]);

                    // Log transactions
                    InventoryNoteFacade::logTransaction(
                        $transferOutTypeId,
                        $source,
                        $fromStockQty,
                        $source->stock_qty,
                        -$qty,
                        $transfer->id,
                        'inventory_transfers'
                    );

                    InventoryNoteFacade::logTransaction(
                        $transferInTypeId,
                        $target,
                        $targetBefore,
                        $target->stock_qty,
                        $qty,
                        $transfer->id,
                        'inventory_transfers'
                    );
                }

                return $transfer;
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Transfer completed successfully',
                'data' => [
                    'transfer_id' => $result->id
                ]
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

}
