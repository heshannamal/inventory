<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ColorMaster;
use App\Models\InventoryType;
use App\Models\MainCategoryDbModel;
use App\Models\MasterStock;
use App\Models\ProductCategoryDbModel;
use App\Models\ProductCategoryListDbModel;
use App\Models\ProductDisplayDetail;
use App\Models\SalesChannel;
use App\Models\SalesChannelSubProduct;
use App\Models\SubProduct;
use App\Models\SubProductDbModel;
use App\Models\SubProductPrice;
use App\Models\ProductMainCategoryDbModel;
use App\Models\ProductSportDbModel;
use App\Models\Size;
use App\Models\SportDbModel;
use domain\Facades\ProductMasterFacade\ProductMasterFacade;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
     * GET /api/v1/products
     * Returns paginated products for the sales channel identified by the API-Key.
     *
     * Query params:
     *   - sales_channel_id  (int, optional if channel is resolved via API key)
     *   - search            (string, optional) — searches product_name / sub_product_no
     *   - category_id       (int, optional)   — filter by main category
     *   - per_page          (int, default 30)
     */
    public function index(Request $request)
    {
        try {
            $inventoryTypeId = $this->resolveInventoryTypeId($request);
            $salesChannelId = $this->resolveSalesChannelId($request);

            if (!$salesChannelId) {
                return response()->json([
                    'success' => false,
                    'message' => 'A valid sales_channel_id is required.',
                ], 422);
            }

            // Get sub_product IDs and allowed inventory_type IDs assigned and active for this channel
            $allowed = SalesChannelSubProduct::getAllowedForSalesChannel($salesChannelId);
            $allowedSubProductIds = $allowed['sub_product_ids'];
            $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
            $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

            $query = SubProductDbModel::with([
                    'productDetails',
                    'productDetails.productSizes',
                    'productDetails.productFabric',
                    'productDetails.productCategories.categories',
                    'productDetails.productMainCategories.mainCategory',
                    'productDetails.productSport.sport',
                    'masterStock' => function ($q) use ($allowedInventoryTypeIds) {
                        $q->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                    },
                    'masterStock.size',
                    'masterStock.color',
                    'embellishmentTypes',
                ])
                ->where('active', 1)
                ->whereIn('id', $allowedSubProductIds);

            // Search filter
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'LIKE', "%{$search}%")
                      ->orWhere('sub_product_no', 'LIKE', "%{$search}%");
                });
            }

            // Category filter
            if ($request->filled('category_id')) {
                $productIds = ProductMainCategoryDbModel::where('main_category_id', $request->input('category_id'))
                    ->pluck('product_id');
                $query->whereHas('productDetails', function ($q) use ($productIds) {
                    $q->whereIn('id', $productIds);
                });
            }

            $perPage = (int) $request->input('per_page', 30);
            $subProducts = $query->paginate($perPage);

            SalesChannelSubProduct::filterLoadedMasterStocks($subProducts->getCollection(), $inventoryTypesBySubProduct);
            ProductMasterFacade::bindProductDisplayDetails($subProducts->getCollection(), $inventoryTypeId);

            return response()->json([
                'success'          => true,
                'sales_channel_id' => $salesChannelId,
                'data'             => $subProducts,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function get_main_categories(Request $request)
    {
        try {
            $main_categories = MainCategoryDbModel::select('id', 'category_name', 'style_image')->orderBy('category_name')->get();
            return response()->json([
                'success'          => true,
                'main_categories'  => $main_categories,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function get_sports(Request $request)
    {
        try {
            $sports = SportDbModel::select('id', 'sport_name', 'sport_image', 'catalog_image')->where('active', 1)
                        ->orderBy('sport_name')
                        ->get();
            return response()->json([
                'success'          => true,
                'sports'           => $sports,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function get_product_categories(Request $request)
    {
        try {
            $productCategories = ProductCategoryDbModel::select('id', 'product_category_name', 'category_image')->where('active', 1)
                        ->orderBy('product_category_name')
                        ->get();
            return response()->json([
                'success'          => true,
                'product_categories'=> $productCategories,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function get_products(Request $request)
    {
        try {
            $inventoryTypeId = $this->resolveInventoryTypeId($request);
            $salesChannelId = $this->resolveSalesChannelId($request);

            if (!$salesChannelId) {
                return response()->json([
                    'success' => false,
                    'message' => 'A valid Sales Channel Id is required.',
                ], 422);
            }
            // return $salesChannelId;
            $selectedCategory = $request->input('selectedCategory') ?: null;
            $selectedGender   = $request->input('selectedGender')   ?: null;
            $selectedSport    = $request->input('selectedSport')    ?: null;
            $selectedStyle    = $request->input('selectedStyle')    ?: null;
            $searchText    = $request->input('search')    ?: null;

            $selectedGender1 = $selectedGender;

            $allowed = SalesChannelSubProduct::getInStockForSalesChannel($salesChannelId, true);
            $allowedSubProductIds = $allowed['sub_product_ids'];
            $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
            $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

            $query = SubProductDbModel::with([
                    'productDetails',
                    'availableColors' => function ($q) use ($allowedInventoryTypeIds) {
                        $q->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                    },
                ])
                ->where('active', 1)
                ->whereIn('id', $allowedSubProductIds);

            $query->whereHas('productDetails', function ($q) use ($selectedCategory, $selectedGender1, $selectedSport, $selectedStyle) {
                // Category Filter
                if ($selectedCategory && $selectedCategory != '5') {
                    $productIds = ProductMainCategoryDbModel::where('main_category_id', $selectedCategory)->pluck('product_id');
                    $q->whereIn('id', $productIds);
                }

                // Gender Filter
                if ($selectedGender1 && $selectedGender1 !== 'All') {
                    $q->whereIn('gender', [$selectedGender1, 'Uni']);
                }

                // Sport Filter
                if ($selectedSport && $selectedSport != '18') {
                    $sportProductIds = ProductSportDbModel::whereIn('sport_id', [$selectedSport, 18])->pluck('product_id');

                    $q->whereIn('id', $sportProductIds);
                }

                // Style Filter
                if ($selectedStyle && $selectedStyle !== '0' && $selectedStyle !== 'All') {
                    $styleProductIds = ProductCategoryListDbModel::where('product_category_id', $selectedStyle)->pluck('product_id')->toArray();

                    $q->whereIn('id', $styleProductIds);
                }
            });

            if($searchText != null && $searchText != ''){

                $query->where(function ($query) use ($searchText) {

                    $query->whereHas('productDetails', function ($q) use ($searchText) {
                        $q->where('gender', 'like', '%'.$searchText.'%');
                    })

                    ->orWhere('sub_product_no', 'like', '%'.$searchText.'%')

                    ->orWhere(function ($q) use ($searchText) {
                        $q->whereNotNull('show_in_catalog_name')
                        ->where('show_in_catalog_name', 'like', '%'.$searchText.'%');
                    })

                    ->orWhere(function ($q) use ($searchText) {
                        $q->whereNull('show_in_catalog_name')
                        ->where('product_name', 'like', '%'.$searchText.'%');
                    });
                });
            }

            // $perPage = (int) $request->input('per_page', 30);
            // $subProducts = $query->paginate($perPage);
            $subProducts = $query->get();

            ProductMasterFacade::bindProductDisplayDetails($subProducts, $inventoryTypeId);
            $this->bindStockAvailableColors($subProducts, $inventoryTypesBySubProduct, $allowedInventoryTypeIds);

            return response()->json([
                'success'          => true,
                'sales_channel_id' => $salesChannelId,
                'data'             => $subProducts,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/v1/products/{id}
     * Returns full details for a single sub-product by ID, scoped to the sales channel.
     */
    public function show(Request $request, $id)
    {
        try {
            $inventoryTypeId = $this->resolveInventoryTypeId($request);
            $salesChannelId = $this->resolveSalesChannelId($request);

            // Verify the sub-product belongs to this sales channel and collect allowed inventory types
            $allowed = SalesChannelSubProduct::getAllowedForSalesChannel($salesChannelId, (int) $id);
            $allowedInventoryTypeIds = $allowed['inventory_type_ids'];

            if (empty($allowed['sub_product_ids'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found or not available in this sales channel.',
                ], 404);
            }

            $subProduct = SubProductDbModel::with([
                    'productDetails',
                    'productDetails.productSizes',
                    'productDetails.productFabrics',
                    'productDetails.productFabric',
                    'productDetails.productEmbellishmentTypes',
                    'productDetails.productCategories.categories',
                    'productDetails.productMainCategories.mainCategory',
                    'productDetails.productSport.sport',
                    'productDetails.productAttributes',
                    'productDetails.productFactories',
                    'masterStock' => function ($q) use ($allowedInventoryTypeIds) {
                        $q->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                    },
                    'masterStock.size',
                    'masterStock.color',
                    'masterStock.inventoryType',
                    'embellishmentTypes',
                    'availableColors' => function ($q) use ($allowedInventoryTypeIds) {
                        $q->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                    },
                ])
                ->where('active', 1)
                ->find($id);

            if (!$subProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found.',
                ], 404);
            }

            ProductMasterFacade::bindProductDisplayDetails([$subProduct], $inventoryTypeId);

            return response()->json([
                'success'          => true,
                'sales_channel_id' => $salesChannelId,
                'data'             => $subProduct,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/v1/sales-channels
     * Lists all active sales channels.
     */
    public function salesChannels(Request $request)
    {
        try {
            $channels = SalesChannel::where('is_active', 1)
                ->select('id', 'name', 'description')
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $channels,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/v1/inventory-types
     * Lists all active inventory types.
     */
    public function inventoryTypes(Request $request)
    {
        try {
            $inventoryTypes = InventoryType::where('is_active', 1)
                ->select('id', 'name', 'description')
                ->orderBy('id')
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $inventoryTypes,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Resolve the sales_channel_id from:
     *  1. The API-Key header — finds the matching SystemAPI record, then uses
     *     the ?sales_channel_id query param; OR
     *  2. The ?sales_channel_id query param directly.
     */
    private function resolveSalesChannelId(Request $request): ?int
    {
        // Prefer explicit query param
        if ($request->header('sales-channel-id') && $request->header('sales-channel-id') != null) {
            return (int) $request->header('sales-channel-id');
        }

        return null;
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

    /**
     * Batch the actual stock color choices for storefront cards. Keep the
     * general availableColors relation unchanged for other catalog consumers.
     */
    private function bindStockAvailableColors($products, array $inventoryTypesBySubProduct, array $allowedInventoryTypeIds): void
    {
        $ids = $products->pluck('id')->all();
        $stocks = collect();
        if (!empty($ids) && !empty($allowedInventoryTypeIds)) {
            foreach (array_chunk($ids, 1000) as $chunk) {
                $query = MasterStock::whereIn('sub_product_id', $chunk)
                    ->whereIn('inventory_type_id', $allowedInventoryTypeIds)
                    ->where('is_active', 1)->where('stock_qty', '>', 0)
                    ->whereNotNull('color_master_id');
                $stocks = $stocks->concat($query->select('sub_product_id', 'inventory_type_id', 'color_master_id')->distinct()->get());
            }
        }

        $colors = collect();
        foreach ($stocks->pluck('color_master_id')->unique()->chunk(1000) as $chunk) {
            $colors = $colors->concat(ColorMaster::whereIn('id', $chunk->all())
                ->select('id', 'pantone_code', 'hex')->get());
        }
        $colors = $colors->keyBy('id');
        $byProduct = $stocks->groupBy('sub_product_id');

        foreach ($products as $product) {
            $allowedForProduct = $inventoryTypesBySubProduct[(int) $product->id] ?? [];
            $stockColors = $byProduct->get($product->id, collect())
                ->filter(fn ($row) => in_array((int) $row->inventory_type_id, $allowedForProduct, true))
                ->pluck('color_master_id')->unique()
                ->map(fn ($id) => $colors->get($id))->filter()->values();
            // Empty is authoritative: this product has no stocked color options.
            $product->setAttribute('stock_available_colors', $stockColors->all());
        }
    }

    public function get_product_options(Request $request, $id)
    {
        $salesChannelId = $this->resolveSalesChannelId($request);
        $inventoryTypeId = $this->resolveInventoryTypeId($request);

        $stockQry = MasterStock::where('sub_product_id', $id);
        if ($salesChannelId) {
            $allowed = SalesChannelSubProduct::getAllowedForSalesChannel($salesChannelId, (int) $id);
            $stockQry->whereIn('inventory_type_id', $allowed['inventory_type_ids']);
        } elseif ($inventoryTypeId) {
            $stockQry->where('inventory_type_id', $inventoryTypeId);
        }
        $stocks = $stockQry->where('is_active', 1)->where('stock_qty', '>', 0)
            ->get();

        if ($stocks->isEmpty()) {
            return response()->json([
                'sizes' => [],
                'colors' => [],
                'combinations' => []
            ]);
        }

        // Unique size & color IDs
        $sizeIds = $stocks->pluck('size_id')->unique()->values();
        $colorIds = $stocks->pluck('color_master_id')->unique()->values();

        $sizes = Size::whereIn('id', $sizeIds)
            ->select('id', 'size_name')
            ->get();

        $colors = ColorMaster::whereIn('id', $colorIds)
            ->select('id', 'pantone_code', 'hex')
            ->get();

        // 🔥 Important — send valid combinations (aggregated across allowed inventory types)
        $combinations = $stocks
            ->groupBy(fn ($stock) => $stock->size_id . '|' . ($stock->color_master_id ?? 'null'))
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'size_id' => $first->size_id,
                    'color_id' => $first->color_master_id,
                    'stock_qty' => (int) $group->sum('stock_qty'),
                ];
            })
            ->values();

        return response()->json([
            'sizes' => $sizes,
            'colors' => $colors,
            'combinations' => $combinations
        ]);
    }
    public function get_catalog_products(Request $request)
    {
        try {
            $category = $request->input('selectedCategory');
            $gender = $request->input('selectedGender');
            $sport = $request->input('selectedSport');
            $style = $request->input('selectedStyle');
            $search = trim((string) $request->input('search', ''));
            $perPage = min(100, max(1, (int) $request->input('per_page', 30)));

            $query = SubProductDbModel::query()
                ->with([
                    'productDetails',
                    'productDetails.productSizes',
                    'productDetails.productFabric',
                    'productDetails.productCategories.categories',
                    'productDetails.productMainCategories.mainCategory',
                    'productDetails.productSport.sport',
                    'availableColors',
                    'embellishmentTypes',
                ])
                ->where('active', 1)
                ->where('show_in_catalog', 1);

            // Filters restrict browsing, not the underlying catalog visibility.
            if (($category !== null && (string) $category !== '5' && (string) $category !== '0')
                || ($gender !== null && $gender !== '' && $gender !== 'All')
                || ($sport !== null && (string) $sport !== '18' && (string) $sport !== '0')
                || ($style !== null && !in_array((string) $style, ['0', 'All', ''], true))) {
                $query->whereHas('productDetails', function ($q) use ($category, $gender, $sport, $style) {
                    if ($category !== null && !in_array((string) $category, ['0', '5', ''], true)) {
                        $q->whereIn('id', ProductMainCategoryDbModel::query()
                            ->select('product_id')
                            ->where('main_category_id', $category));
                    }
                    if ($gender !== null && $gender !== '' && $gender !== 'All') {
                        $q->whereIn('gender', [$gender, 'Uni']);
                    }
                    if ($sport !== null && !in_array((string) $sport, ['0', '18', ''], true)) {
                        $q->whereIn('id', ProductSportDbModel::query()
                            ->select('product_id')
                            ->whereIn('sport_id', [$sport, 18]));
                    }
                    if ($style !== null && !in_array((string) $style, ['0', 'All', ''], true)) {
                        $q->whereIn('id', ProductCategoryListDbModel::query()
                            ->select('product_id')
                            ->where('product_category_id', $style));
                    }
                });
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('productDetails', function ($details) use ($search) {
                        $details->where('gender', 'like', '%'.$search.'%');
                    })
                    ->orWhere('sub_product_no', 'like', '%'.$search.'%')
                    ->orWhere(function ($product) use ($search) {
                        $product->whereNotNull('show_in_catalog_name')
                            ->where('show_in_catalog_name', 'like', '%'.$search.'%');
                    })
                    ->orWhere(function ($product) use ($search) {
                        $product->whereNull('show_in_catalog_name')
                            ->where('product_name', 'like', '%'.$search.'%');
                    });
                });
            }

            $subProducts = $query->orderBy('id')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $subProducts,
            ]);
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Log::error('Catalog API error', [
                'message' => $exception->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Catalog products are temporarily unavailable.',
            ], 500);
        }
    }
}
