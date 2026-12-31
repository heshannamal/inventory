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

            // sizes for the "Add Row" line of the Adjust Stock popup (same list as the Stock Adjustment page)
            $sizes = Size::whereNotIn('id', [17, 18, 19, 20, 21, 22])->whereIn('size_type', [1, 2])->where('active', 1)->get();

            return view('pages.inventory.index', compact(
                'inventoryTypes',
                'canManageAllInventory',
                'canSelectInventoryType',
                'singleInventoryType',
                'transferTargetInventoryTypes',
                'sizes'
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
            $page = max(1, (int) $request->get('page', 1));
            $perPage = max(1, min(100, (int) $request->get('per_page', 10)));

            $query = SubProduct::with(['product', 'activeSalesChannelSubProducts.salesChannel'])->where('active', 1)->orderBy('id');

            // Apply search filter
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('sub_product_no', 'like', "%{$search}%");
                });
            }

            // Get all results first (we need to filter by stock after calculation)
            $allSubProducts = $query->get();

            // Aggregate once per product AND inventory, then apply the stock filter.
            // The product catalog lives on mysql2; master stocks live on mysql.
            $inventoryTypeNameMap = InventoryType::pluck('name', 'id')->toArray();
            $stockSummaries = collect();
            foreach ($allSubProducts->pluck('id')->chunk(1000) as $ids) {
                $stockQuery = MasterStock::whereIn('sub_product_id', $ids->all())
                    ->where('inventory_type_id', '>', 0);
                if ($scopedIds !== null) {
                    $stockQuery->whereIn('inventory_type_id', $scopedIds);
                }
                $stockSummaries = $stockSummaries->concat($stockQuery
                    ->select('sub_product_id', 'inventory_type_id')
                    ->selectRaw('COALESCE(SUM(stock_qty), 0) as total_stock, COUNT(*) as variant_count, MAX(updated_at) as last_update')
                    ->groupBy('sub_product_id', 'inventory_type_id')
                    ->orderBy('inventory_type_id')->get());
            }
            $stockSummaries = $stockSummaries->groupBy('sub_product_id');
            $filteredProducts = [];

            foreach ($allSubProducts as $subProduct) {
                $inventoryRows = $stockSummaries->get($subProduct->id, collect());

                // Preserve the selected-inventory catalog's zero-stock products
                // even before their first stock record is created.
                if ($selectedInventoryId && $inventoryRows->isEmpty()) {
                    $inventoryRows = collect([(object) [
                        'inventory_type_id' => $selectedInventoryId,
                        'total_stock' => 0,
                        'variant_count' => 0,
                        'last_update' => null,
                    ]]);
                }
                $inventoryRows = $inventoryRows->filter(function ($row) use ($stockFilter) {
                    $total = (int) $row->total_stock;
                    return !($stockFilter === 'in_stock' && $total < 1)
                        && !($stockFilter === 'out_of_stock' && $total > 0);
                });
                if ($inventoryRows->isEmpty()) {
                    continue;
                }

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

                foreach ($inventoryRows as $stockSummary) {
                    $inventoryId = (int) $stockSummary->inventory_type_id;
                    $totalStock = (int) $stockSummary->total_stock;
                    $variantCount = (int) $stockSummary->variant_count;
                    $vendorLabel = $inventoryTypeNameMap[$inventoryId] ?? 'Inventory #'.$inventoryId;

                    $salesChannelsArray = [];
                    if (isset($subProduct->activeSalesChannelSubProducts) && $subProduct->activeSalesChannelSubProducts->count() > 0) {
                        $salesChannelsArray = $subProduct->activeSalesChannelSubProducts
                            ->filter(function ($scsp) use ($inventoryId) {
                                return (int) $scsp->inventory_type_id === $inventoryId && $scsp->salesChannel;
                            })
                            ->unique('sales_channel_id')
                            ->map(function ($scsp) {
                                return [
                                    'id' => $scsp->salesChannel->id,
                                    'name' => $scsp->salesChannel->name,
                                ];
                            })
                            ->values()
                            ->toArray();
                    }

                    $filteredProducts[] = [
                        'id' => $subProduct->id,
                        'inventory_type_id' => $inventoryId,
                        'row_key' => $subProduct->id.'-'.$inventoryId,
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
                        'last_update' => $stockSummary->last_update
                            ? \Illuminate\Support\Carbon::parse($stockSummary->last_update)->format('d M Y') : null,
                        'total_stock' => $totalStock,
                        'default_image' => $defaultImageUrl,
                    ];
                }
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
            $subProduct = SubProduct::find($subProductId);

            if (!$subProduct) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Sub Product not found'
                ], 404);
            }

            $inventoryTypeRaw = $request->query('inventory_type_id', $request->query('inventory_type'));
            if ($inventoryTypeRaw === null || $inventoryTypeRaw === '' || (int) $inventoryTypeRaw <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Inventory type is required'
                ], 422);
            }
            $inventoryType = (int) $inventoryTypeRaw;

            if (!Auth::user()->canManageAllInventoryTypes() && !Auth::user()->hasInventoryType($inventoryType)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have access to this inventory type.'
                ], 403);
            }

            $channelEntries = SalesChannelSubProduct::with('salesChannel')
                ->where('sub_product_id', $subProductId)
                ->where('inventory_type_id', $inventoryType)
                ->where('is_active', 1)
                ->get();

            $salesChannels = [];
            foreach ($channelEntries as $scsp) {
                if ($scsp->salesChannel) {
                    $salesChannels[] = [
                        'id' => $scsp->salesChannel->id,
                        'name' => $scsp->salesChannel->name,
                        'is_active' => $scsp->is_active,
                        'inventory_type_id' => $scsp->inventory_type_id,
                        'sales_channel_sub_product_id' => $scsp->id
                    ];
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

            $inventoryTypeRaw = $request->input('inventory_type_id', $request->input('inventory_type'));
            if ($inventoryTypeRaw === null || $inventoryTypeRaw === '' || (int) $inventoryTypeRaw <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Inventory type is required'
                ], 422);
            }
            $inventoryType = (int) $inventoryTypeRaw;

            if (!InventoryType::whereKey($inventoryType)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid inventory type'
                ], 422);
            }

            if (!Auth::user()->canManageAllInventoryTypes() && !Auth::user()->hasInventoryType($inventoryType)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have access to this inventory type.'
                ], 403);
            }

            $salesChannelIds = array_values(array_unique(array_map('intval', $request->input('sales_channel_ids', []))));

            // Get existing sales channel sub products for this sub product and inventory type
            $existing = SalesChannelSubProduct::where('sub_product_id', $subProductId)
                ->where('inventory_type_id', $inventoryType)
                ->get();
            $existingIds = $existing->pluck('sales_channel_id')->map(fn ($id) => (int) $id)->toArray();

            // Delete removed sales channels
            $toDelete = array_diff($existingIds, $salesChannelIds);
            if (!empty($toDelete)) {
                SalesChannelSubProduct::where('sub_product_id', $subProductId)
                    ->where('inventory_type_id', $inventoryType)
                    ->whereIn('sales_channel_id', $toDelete)
                    ->delete();
            }

            // Ensure kept sales channels remain active
            $toKeep = array_intersect($existingIds, $salesChannelIds);
            if (!empty($toKeep)) {
                SalesChannelSubProduct::where('sub_product_id', $subProductId)
                    ->where('inventory_type_id', $inventoryType)
                    ->whereIn('sales_channel_id', $toKeep)
                    ->where('is_active', '!=', 1)
                    ->update(['is_active' => 1]);
            }

            // Add new sales channels
            $toAdd = array_diff($salesChannelIds, $existingIds);
            foreach ($toAdd as $salesChannelId) {
                SalesChannelSubProduct::create([
                    'sub_product_id' => $subProductId,
                    'inventory_type_id' => $inventoryType,
                    'sales_channel_id' => $salesChannelId,
                    'is_active' => 1
                ]);
            }

            // Get updated sales channels
            $salesChannelsArray = [];
            if (!empty($salesChannelIds)) {
                $updatedSalesChannels = SalesChannelFacade::getChannelsByIds($salesChannelIds);
                $salesChannelsArray = $updatedSalesChannels->map(function($channel) {
                    return [
                        'id' => $channel->id,
                        'name' => $channel->name
                    ];
                })->values()->toArray();
            }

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

            foreach ($selections as $selection) {
                if (isset($selection['inventory_type_id']) && (int) $selection['inventory_type_id'] !== $fromInventoryTypeId) {
                    return response()->json(['status' => 'error', 'message' => 'Select items from one source inventory per transfer.'], 422);
                }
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

                if (($sel['selection_level'] ?? null) === 'size' || ($size !== null && $size !== 'null' && $size !== '')) {
                    $sizeId = (int)$size;
                    $allowSubColorSize[$subId][$colorKey][$sizeId] = true;
                } elseif (($sel['selection_level'] ?? null) === 'color' || ($color !== null && $color !== 'null' && $color !== '')) {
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
