<?php

namespace App\Http\Controllers;

use App\Traits\BarcodeHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SubProduct;
use App\Models\MasterStock;
use App\Models\ProductCategory;
use App\Models\SubProductPrice;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use domain\Facades\SalesChannelFacade\SalesChannelFacade;

class BarcodeController extends Controller
{

    use BarcodeHelper;

    /**
     * Display the barcode products list page.
     */
    public function index()
    {
        if (auth()->user()->can('manage barcodes')) {
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            return view('pages.barcodes.index', compact('inventoryTypes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get products list in JSON format (Ajax table, matches inventory structure).
     */
    public function getProducts(Request $request)
    {
        if (!auth()->user()->can('manage barcodes')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $search = $request->get('search', '');
            $inventory_type = $request->get('inventory_type', '');
            $stockFilter = $request->get('stock_filter', 'in_stock');
            $page = $request->get('page', 1);
            $perPage = $request->get('per_page', 10);

            $query = SubProduct::with(['product', 'activeSalesChannelSubProducts.salesChannel']);

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('sub_product_no', 'like', "%{$search}%");
                });
            }

            $allSubProducts = $query->get();
            $inventoryTypeModel = $inventory_type ? InventoryTypeFacade::getTypeById($inventory_type) : null;
            $filteredProducts = [];

            foreach ($allSubProducts as $subProduct) {
                $totalStock = 0;
                $variantCount = 0;

                $stockQry = MasterStock::where('sub_product_id', $subProduct->id);
                if ($inventory_type) {
                    $stockQry->where('inventory_type_id', $inventory_type);
                }
                $stocks = $stockQry->get();

                foreach ($stocks as $stock) {
                    $totalStock += $stock->stock_qty ?? 0;
                    $variantCount++;
                }

                if ($stockFilter === 'in_stock' && $totalStock < 1) {
                    continue;
                } elseif ($stockFilter === 'out_of_stock' && $totalStock > 0) {
                    continue;
                }

                $pCategory = '';
                if ($subProduct->product && $subProduct->product->productCategories) {
                    $productCategoryIds = $subProduct->product->productCategories->pluck('product_category_id')->toArray();
                    $uniqueProductCategoryIds = array_unique($productCategoryIds);
                    $productCategories = ProductCategory::whereIn('id', $uniqueProductCategoryIds)->get();
                    foreach ($productCategories as $key => $productCategory) {
                        $pCategory .= $key == 0 ? $productCategory->product_category_name : ', ' . $productCategory->product_category_name;
                    }
                }

                $defaultImageUrl = asset('assets/img/products/product_no_image.png');
                $imageUrl = $subProduct->mockup_img_1 ? ec_asset($subProduct->mockup_img_1) : $defaultImageUrl;

                $filteredProducts[] = [
                    'id' => $subProduct->id,
                    'product_name' => $subProduct->product_name ?? 'N/A',
                    'product_no' => $subProduct->product_no ?? '',
                    'sub_product_no' => $subProduct->sub_product_no ?? '',
                    'image' => $imageUrl,
                    'inventory' => $totalStock > 0 ? "{$totalStock} in stock for {$variantCount} variants" : "0 in stock",
                    'inventory_simple' => $totalStock > 0 ? "{$totalStock} in stock" : "0 in stock",
                    'category' => $pCategory,
                    'vendor' => $inventoryTypeModel ? $inventoryTypeModel->name : 'Common',
                    'total_stock' => $totalStock,
                    'default_image' => $defaultImageUrl,
                ];
            }

            $total = count($filteredProducts);
            $offset = ($page - 1) * $perPage;
            $paginatedProducts = array_slice($filteredProducts, $offset, $perPage);
            $lastPage = ceil($total / $perPage);

            return response()->json([
                'status' => 'success',
                'data' => collect($paginatedProducts),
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

    /**
     * Display the variant drilldown page for a specific product.
     */
    public function variants($id)
    {
        if (auth()->user()->can('manage barcodes')) {
            $subProduct = SubProduct::with(['product'])->findOrFail($id);

            // Fetch retail price (unit price)
            $subProductPrice = SubProductPrice::where('sub_product_no', $subProduct->sub_product_no)
                ->where('price_type', 1)
                ->where('active', 1)
                ->first();
            $price = $subProductPrice ? $subProductPrice->price : 0.00;

            // Fetch master stock items
            $stocks = MasterStock::where('sub_product_id', $id)
                ->with(['size', 'color'])
                ->get();

            // Group stocks by size_id (treat null as 'common')
            $groupedBySize = $stocks->groupBy(function($stock) {
                return $stock->size_id ?? 'common';
            });

            $sizesData = [];
            foreach ($groupedBySize as $sizeId => $sizeStocks) {

                $sizeName = 'Common';
                if ($sizeId !== 'common' && $sizeStocks->first() && $sizeStocks->first()->size) {
                    $sizeName = $sizeStocks->first()->size->size_name;
                }

                $colors = [];
                $unitPrice = 0.00;
                $stockQty = 0;
                $colorId = null;
                $colorName = 'Common';
                $colorHex = '#cccccc';

                foreach ($sizeStocks as $stock) {
                    $colorId = $stock->color_master_id;
                    if ($colorId && $stock->color) {
                        $colorName = $stock->color->pantone_code ?? $stock->color->hex ?? 'N/A';
                        $colorHex = $stock->color->hex ?? '#cccccc';
                    }
                    $stockQty += $stock->stock_qty;
                    $unitPrice = $stock->unit_price;
                }

                $colors[] = [
                    'color_id' => $colorId,
                    'color_name' => $colorName,
                    'color_hex' => $colorHex,
                    'stock_qty' => $stockQty,
                    'unit_price' => $unitPrice,
                ];

                $sizesData[] = [
                    'size_id' => $sizeId === 'common' ? null : $sizeId,
                    'size_name' => $sizeName,
                    'total_stock' => $sizeStocks->sum('stock_qty'),
                    'colors' => $colors,
                ];
            }

            // Sort sizes alphabetically
            usort($sizesData, function($a, $b) {
                return strcmp($a['size_name'], $b['size_name']);
            });

            $barcodeHelper = $this;

            return view('pages.barcodes.variants', compact('subProduct', 'price', 'sizesData', 'barcodeHelper'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }
}
