<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InventoryType;
use App\Models\ProductDisplayDetail;
use App\Models\SubProduct;
use App\Models\SubProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductDisplayDetailController extends Controller
{
    /**
     * Helper to check if current user can manage inventory type selection & filter.
     */
    protected function canManageInventoryType(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return $user->canManageAllInventoryTypes();
    }

    /**
     * Display index view page.
     */
    public function index()
    {
        if (!Auth::user()->can('manage product display settings')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $user = Auth::user();
        $canManageAllInventory = $user->canManageAllInventoryTypes();
        $inventoryTypes = $user->getAccessibleInventoryTypes();
        $canManageInventoryType = $canManageAllInventory || $inventoryTypes->count() > 1;
        $singleInventoryType = !$canManageInventoryType ? $inventoryTypes->first() : null;

        return view('pages.product_display_settings.index', compact(
            'canManageInventoryType',
            'canManageAllInventory',
            'inventoryTypes',
            'singleInventoryType'
        ));
    }

    /**
     * Get paginated sub-products with display details (AJAX).
     */
    public function getData(Request $request)
    {
        if (!Auth::user()->can('manage product display settings')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $user = Auth::user();
        $canManageAllInventory = $user->canManageAllInventoryTypes();
        $inventoryTypeId = $request->input('inventory_type_id');
        $search = trim($request->input('search', ''));
        $perPage = (int) $request->input('per_page', 10);

        // Base query for ProductDisplayDetail
        $detailQuery = ProductDisplayDetail::with('inventoryType');

        if ($canManageAllInventory) {
            if (!empty($inventoryTypeId) && $inventoryTypeId !== 'all') {
                $detailQuery->where('inventory_type_id', (int) $inventoryTypeId);
            }
        } else {
            $allowedIds = $user->getInventoryTypeIds();
            if (!empty($inventoryTypeId) && $inventoryTypeId !== 'all' && in_array((int) $inventoryTypeId, $allowedIds, true)) {
                $detailQuery->where('inventory_type_id', (int) $inventoryTypeId);
            } else {
                $detailQuery->whereIn('inventory_type_id', !empty($allowedIds) ? $allowedIds : [-1]);
            }
        }

        if (!empty($search)) {
            // Find matching sub-product IDs
            $matchedSubProductIds = SubProduct::where('product_name', 'like', "%{$search}%")
                ->orWhere('sub_product_no', 'like', "%{$search}%")
                ->pluck('id')
                ->toArray();

            $detailQuery->where(function ($q) use ($search, $matchedSubProductIds) {
                $q->whereIn('sub_product_id', $matchedSubProductIds)
                  ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // Get sub_product_ids that match criteria
        $subProductIdsWithDetails = $detailQuery->pluck('sub_product_id')->unique()->values()->toArray();

        if (empty($subProductIdsWithDetails)) {
            return response()->json([
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
                'from' => 0,
                'to' => 0,
            ]);
        }

        // Query SubProducts using connection mysql2
        $subProductQuery = SubProduct::whereIn('id', $subProductIdsWithDetails);
        if (!empty($search)) {
            $subProductQuery->orderByRaw("CASE WHEN product_name LIKE ? THEN 1 ELSE 2 END", ["%{$search}%"]);
        } else {
            $subProductQuery->orderBy('id', 'desc');
        }

        $paginatedSubProducts = $subProductQuery->paginate($perPage);

        // Fetch all display details for the sub products on the current page
        $pageSubProductIds = collect($paginatedSubProducts->items())->pluck('id')->toArray();
        $detailsForPageQuery = ProductDisplayDetail::with('inventoryType')
            ->whereIn('sub_product_id', $pageSubProductIds);

        if (!empty($inventoryTypeId) && $inventoryTypeId !== 'all') {
            $detailsForPageQuery->where('inventory_type_id', $inventoryTypeId);
        }

        $allDetailsForPage = $detailsForPageQuery->get()->groupBy('sub_product_id');

        $data = collect($paginatedSubProducts->items())->map(function ($subProduct) use ($allDetailsForPage) {
            $details = $allDetailsForPage->get($subProduct->id, collect());

            return [
                'sub_product_id' => $subProduct->id,
                'sub_product_name' => $subProduct->product_name ?? $subProduct->sub_product_no ?? 'Sub Product #' . $subProduct->id,
                'sub_product_no' => $subProduct->sub_product_no ?? '',
                'details_count' => $details->count(),
                'display_details' => $details->map(function ($d) {
                    return [
                        'id' => $d->id,
                        'product_name' => $d->product_name ?? 'N/A',
                        'product_main_image' => $d->product_main_image_url,
                        'inventory_name' => $d->inventoryType?->name ?? 'N/A',
                        'inventory_type_id' => $d->inventory_type_id,
                        'product_price' => $d->product_price !== null ? '$' . number_format($d->product_price, 2) : 'N/A',
                        'raw_price' => $d->product_price,
                        'created_at' => $d->created_at ? $d->created_at->format('Y-m-d H:i') : '',
                    ];
                }),
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $paginatedSubProducts->currentPage(),
            'last_page' => $paginatedSubProducts->lastPage(),
            'per_page' => $paginatedSubProducts->perPage(),
            'total' => $paginatedSubProducts->total(),
            'from' => $paginatedSubProducts->firstItem(),
            'to' => $paginatedSubProducts->lastItem(),
        ]);
    }

    /**
     * Get sub products for Select2 AJAX search.
     */
    public function getSubProducts(Request $request)
    {
        try {
            $search = trim($request->input('search', ''));
            $query = SubProduct::query();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                      ->orWhere('sub_product_no', 'like', "%{$search}%");
                });
            }

            $subProducts = $query->limit(30)->get();
            $results = $subProducts->map(function ($sp) {
                $name = $sp->product_name ?? $sp->sub_product_no ?? ('ID: ' . $sp->id);
                $code = $sp->sub_product_no ? " ({$sp->sub_product_no})" : '';
                return [
                    'id' => $sp->id,
                    'text' => $name . $code,
                ];
            });

            return response()->json(['results' => $results]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Store new product display detail.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->can('create product display settings') && !Auth::user()->can('manage product display settings')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        $user = Auth::user();
        $canManageAllInventory = $user->canManageAllInventoryTypes();

        if (!$canManageAllInventory) {
            if (!$request->filled('inventory_type_id')) {
                $request->merge(['inventory_type_id' => $user->getPrimaryInventoryTypeId()]);
            }
            if (!$user->hasInventoryType($request->input('inventory_type_id'))) {
                return response()->json(['status' => 'error', 'message' => 'You do not have permission for this inventory type.'], 403);
            }
        }

        $request->validate([
            'sub_product_id' => 'required|integer',
            'inventory_type_id' => 'required|integer',
            'product_name' => 'nullable|string|max:255',
            'product_price' => 'nullable|numeric|min:0',
            'product_main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
        ]);

        try {
            $data = $request->only([
                'sub_product_id',
                'inventory_type_id',
                'product_name',
                'product_price',
            ]);

            // Process image file uploads
            $imageKeys = ['product_main_image', 'product_sub_image_1', 'product_sub_image_2', 'product_sub_image_3'];
            foreach ($imageKeys as $key) {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $path = Storage::disk('public')->putFile('product_display_settings', $file);
                    $data[$key] = 'public/storage/' . $path;
                }
            }

            ProductDisplayDetail::create($data);

            if ($request->ajax()) {
                return response()->json(['status' => 'success', 'message' => 'Product Display Detail stored successfully!']);
            }

            return redirect()->back()->with('success', 'Product Display Detail stored successfully!');
        } catch (\Throwable $th) {
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    /**
     * Show detail data for Modal View.
     */
    public function show($id)
    {
        try {
            $detail = ProductDisplayDetail::with('inventoryType')->findOrFail($id);
            $subProduct = SubProduct::find($detail->sub_product_id);

            // Fetch actual price from SubProductPrice or subProduct
            $actualPriceFormatted = 'N/A';
            if ($subProduct) {
                $priceRecord = SubProductPrice::where('sub_product_no', $subProduct->sub_product_no)
                    ->where('price_type', 1)
                    ->where('active', 1)
                    ->first();
                if ($priceRecord && $priceRecord->price !== null) {
                    $actualPriceFormatted = '$' . number_format($priceRecord->price, 2);
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $detail->id,
                    'product_name' => $detail->product_name ?? 'N/A',
                    'display_price' => $detail->product_price !== null ? '$' . number_format($detail->product_price, 2) : 'N/A',
                    'raw_display_price' => $detail->product_price,
                    'actual_product_name' => $subProduct ? ($subProduct->product_name ?? $subProduct->sub_product_no) : 'N/A',
                    'actual_price' => $actualPriceFormatted,
                    'inventory_name' => $detail->inventoryType?->name ?? 'N/A',
                    'product_main_image' => $detail->product_main_image_url,
                    'product_sub_image_1' => $detail->product_sub_image_1_url,
                    'product_sub_image_2' => $detail->product_sub_image_2_url,
                    'product_sub_image_3' => $detail->product_sub_image_3_url,
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Show edit data for form.
     */
    public function edit($id)
    {
        if (!Auth::user()->can('edit product display settings') && !Auth::user()->can('manage product display settings')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $detail = ProductDisplayDetail::findOrFail($id);
            $subProduct = SubProduct::find($detail->sub_product_id);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => $detail->id,
                    'sub_product_id' => $detail->sub_product_id,
                    'sub_product_text' => $subProduct ? (($subProduct->product_name ?? $subProduct->sub_product_no) . " ({$subProduct->sub_product_no})") : ('ID: ' . $detail->sub_product_id),
                    'inventory_type_id' => $detail->inventory_type_id,
                    'product_name' => $detail->product_name,
                    'product_price' => $detail->product_price,
                    'product_main_image' => $detail->product_main_image_url,
                    'product_sub_image_1' => $detail->product_sub_image_1_url,
                    'product_sub_image_2' => $detail->product_sub_image_2_url,
                    'product_sub_image_3' => $detail->product_sub_image_3_url,
                ],
            ]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    /**
     * Update product display detail.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->can('edit product display settings') && !Auth::user()->can('manage product display settings')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        $detail = ProductDisplayDetail::findOrFail($id);
        $user = Auth::user();
        $canManageAllInventory = $user->canManageAllInventoryTypes();

        if (!$canManageAllInventory) {
            if (!$request->filled('inventory_type_id')) {
                $request->merge(['inventory_type_id' => $user->getPrimaryInventoryTypeId()]);
            }
            if (!$user->hasInventoryType($request->input('inventory_type_id'))) {
                return response()->json(['status' => 'error', 'message' => 'You do not have permission for this inventory type.'], 403);
            }
        }

        $request->validate([
            'sub_product_id' => 'required|integer',
            'inventory_type_id' => 'required|integer',
            'product_name' => 'nullable|string|max:255',
            'product_price' => 'nullable|numeric|min:0',
            'product_main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'product_sub_image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
        ]);

        try {
            $data = $request->only([
                'sub_product_id',
                'inventory_type_id',
                'product_name',
                'product_price',
            ]);

            // Handle file replacements
            $imageKeys = ['product_main_image', 'product_sub_image_1', 'product_sub_image_2', 'product_sub_image_3'];
            foreach ($imageKeys as $key) {
                if ($request->hasFile($key)) {
                    // Delete existing file if present
                    if (!empty($detail->$key)) {
                        $relativePath = str_replace('storage/', '', $detail->$key);
                        if (Storage::disk('public')->exists($relativePath)) {
                            Storage::disk('public')->delete($relativePath);
                        }
                    }

                    $file = $request->file($key);
                    $path = Storage::disk('public')->putFile('product_display_settings', $file);
                    $data[$key] = 'storage/' . $path;
                }
            }

            $detail->update($data);

            if ($request->ajax()) {
                return response()->json(['status' => 'success', 'message' => 'Product Display Detail updated successfully!']);
            }

            return redirect()->back()->with('success', 'Product Display Detail updated successfully!');
        } catch (\Throwable $th) {
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    /**
     * Delete product display detail.
     */
    public function destroy($id)
    {
        if (!Auth::user()->can('delete product display settings') && !Auth::user()->can('manage product display settings')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        try {
            $detail = ProductDisplayDetail::findOrFail($id);

            // Clean up files
            $imageKeys = ['product_main_image', 'product_sub_image_1', 'product_sub_image_2', 'product_sub_image_3'];
            foreach ($imageKeys as $key) {
                if (!empty($detail->$key)) {
                    $relativePath = str_replace('storage/', '', $detail->$key);
                    if (Storage::disk('public')->exists($relativePath)) {
                        Storage::disk('public')->delete($relativePath);
                    }
                }
            }

            $detail->delete();

            return response()->json(['status' => 'success', 'title' => 'Success', 'message' => 'Product Display Detail deleted successfully!']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'title' => 'Error', 'message' => $th->getMessage()], 500);
        }
    }
}
