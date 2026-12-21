<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ColorMaster;
use App\Models\InventoryTransactionLog;
use App\Models\InventoryTransactionType;
use App\Models\InventoryType;
use App\Models\MasterStock;
use App\Models\Product;
use App\Models\Size;
use App\Models\StockAdjustment;
use App\Models\SubProduct;
use App\Models\User;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use domain\Facades\InventoryFacade\InventoryStockFacade;

class StockAdjustmentController extends Controller
{
    /**
     * Display the Stock Adjustment page.
     */
    public function index(Request $request)
    {
        if (auth()->user()->can('manage stock adjustment')) {
            $inventoryTypes = InventoryType::where('is_active', 1)->orderBy('name')->get();
            $sizes          = Size::whereNotIn('id',[17,18,19,20,21,22])->whereIn('size_type', [1,2])->where('active', 1)->get();

            return view('pages.stock_adjustment.index', compact('inventoryTypes', 'sizes'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get paginated list of stock adjustment records (AJAX).
     */
    public function getAdjustments(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $startDate    = $request->input('start_date');
        $endDate      = $request->input('end_date');
        $perPage      = $request->input('per_page', 15);
        $page         = $request->input('page', 1);
        $inventoryTypeId = $request->input('inventory_type_id');
        $subProductId    = $request->input('sub_product_id');
        $searchInput     = $request->input('search_input');

        $query = StockAdjustment::with([
            'subProduct',
            'inventoryType',
            'color',
            'size',
            'performedBy',
        ])
        ->orderBy('created_at', 'desc');

        if ($startDate && !$endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $query->where('created_at', '>=', $start);
        } elseif (!$startDate && $endDate) {
            $end   = Carbon::parse($endDate)->endOfDay();
            $query->where('created_at', '<=', $end);
        } elseif ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end   = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }

        if ($inventoryTypeId) {
            $query->where('inventory_type_id', $inventoryTypeId);
        }

        if ($subProductId) {
            $query->where('sub_product_id', $subProductId);
        }

        if ($searchInput) {
            // Fetch matching IDs from mysql2 models
            $subProductIds = SubProduct::where('product_name', 'like', "%{$searchInput}%")
                ->orWhere('sub_product_no', 'like', "%{$searchInput}%")
                ->pluck('id')
                ->toArray();

            $sizeIds = Size::where('size_name', 'like', "%{$searchInput}%")
                ->pluck('id')
                ->toArray();

            $colorIds = ColorMaster::where('pantone_code', 'like', "%{$searchInput}%")
                ->orWhere('hex', 'like', "%{$searchInput}%")
                ->pluck('id')
                ->toArray();

            // Fetch matching user IDs from mysql model (performed_by / created_by)
            $userIds = User::where('name', 'like', "%{$searchInput}%")
                ->pluck('id')
                ->toArray();

            $query->where(function ($q) use ($subProductIds, $sizeIds, $colorIds, $userIds, $searchInput) {
                $q->whereIn('sub_product_id', $subProductIds)
                  ->orWhereIn('size_id', $sizeIds)
                  ->orWhereIn('color_master_id', $colorIds)
                  ->orWhereIn('created_by', $userIds)
                  ->orWhere('reason', 'like', "%{$searchInput}%");
            });
        }

        $adjustments = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data'         => $adjustments->items(),
            'current_page' => $adjustments->currentPage(),
            'last_page'    => $adjustments->lastPage(),
            'per_page'     => $adjustments->perPage(),
            'total'        => $adjustments->total(),
            'from'         => $adjustments->firstItem(),
            'to'           => $adjustments->lastItem(),
        ]);
    }

    /**
     * Get sub-products for a given inventory type (AJAX, for Select2).
     */
    public function getSubProducts(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search          = $request->input('search', '');
        $inventoryTypeId = $request->input('inventory_type_id');

        $subProductIds = MasterStock::when($inventoryTypeId, function ($q) use ($inventoryTypeId) {
                $q->where('inventory_type_id', $inventoryTypeId);
            })
            ->pluck('sub_product_id')
            ->unique()
            ->toArray();

        $query = SubProduct::where('active', 1)->whereIn('id', $subProductIds);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('sub_product_no', 'like', "%{$search}%");
            });
        }

        $subProducts = $query->orderBy('product_name')->limit(30)->get();

        $results = $subProducts->map(function ($sp) {
            return [
                'id'   => $sp->id,
                'text' => $sp->product_name . ($sp->sub_product_no ? ' (' . $sp->sub_product_no . ')' : ''),
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Get sizes for a given sub-product + inventory type (AJAX).
     */
    public function getSizes(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $subProductId    = $request->input('sub_product_id');
        $inventoryTypeId = $request->input('inventory_type_id');

        if (!$subProductId || !$inventoryTypeId) {
            return response()->json(['results' => []]);
        }

        $stocks = MasterStock::where('sub_product_id', $subProductId)
            ->where('inventory_type_id', $inventoryTypeId)
            ->get();

        $sizeIds = $stocks->pluck('size_id')->unique()->toArray();
        $sizes   = Size::whereIn('id', $sizeIds)->orderBy('size_name')->get();

        $results = $sizes->map(function ($size) use ($stocks) {
            $totalStock = $stocks->where('size_id', $size->id)->sum('stock_qty');
            return [
                'id'          => $size->id,
                'text'        => $size->size_name,
                'stock_qty'   => $totalStock,
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Get colors for a given sub-product + inventory type + size (AJAX).
     */
    public function getColors(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $subProductId    = $request->input('sub_product_id');
        $inventoryTypeId = $request->input('inventory_type_id');
        $sizeId          = $request->input('size_id');

        if (!$subProductId || !$inventoryTypeId || !$sizeId) {
            return response()->json(['results' => []]);
        }

        $stocks = MasterStock::where('sub_product_id', $subProductId)
            ->where('inventory_type_id', $inventoryTypeId)
            ->where('size_id', $sizeId)
            ->whereNotNull('color_master_id')
            ->get();

        $colorIds = $stocks->pluck('color_master_id')->unique()->toArray();

        if (empty($colorIds)) {
            return response()->json(['results' => []]);
        }

        $colors = ColorMaster::whereIn('id', $colorIds)->get();

        $results = $colors->map(function ($color) use ($stocks) {
            $stock = $stocks->firstWhere('color_master_id', $color->id);
            return [
                'id'        => $color->id,
                'text'      => $color->pantone_code ?? $color->hex ?? 'Color #' . $color->id,
                'hex'       => $color->hex ?? '#cccccc',
                'stock_qty' => $stock ? $stock->stock_qty : 0,
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Get current stock quantity for a specific stock row (AJAX).
     */
    public function getCurrentStock(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $subProductId    = $request->input('sub_product_id');
        $inventoryTypeId = $request->input('inventory_type_id');
        $sizeId          = $request->input('size_id');
        $colorMasterId   = $request->input('color_master_id'); // nullable

        if (!$subProductId || !$inventoryTypeId || !$sizeId) {
            return response()->json(['stock_qty' => null]);
        }

        $query = MasterStock::where('sub_product_id', $subProductId)
            ->where('inventory_type_id', $inventoryTypeId)
            ->where('size_id', $sizeId);

        if ($colorMasterId) {
            $query->where('color_master_id', $colorMasterId);
        } else {
            $query->whereNull('color_master_id');
        }

        $stock = $query->first();

        return response()->json([
            'stock_qty' => $stock ? $stock->stock_qty : 0,
        ]);
    }

    /**
     * Store stock adjustments (AJAX). Supports multiple item records at once.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }

        // Support both array 'items' and flat single item
        $items = $request->input('items');
        if (!$items && $request->has('inventory_type_id')) {
            $items = [$request->all()];
        }

        if (empty($items) || !is_array($items)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'At least one adjustment item is required.',
            ], 422);
        }

        // Validate each item
        $rules = [];
        $messages = [];
        foreach ($items as $index => $item) {
            $rules["items.{$index}.inventory_type_id"] = 'required|integer';
            $rules["items.{$index}.sub_product_id"]    = 'required|integer';
            $rules["items.{$index}.size_id"]           = 'required|integer';
            $rules["items.{$index}.color_master_id"]   = 'nullable|integer';
            $rules["items.{$index}.quantity"]          = 'required|integer|not_in:0';
            $rules["items.{$index}.reason"]            = 'required|string|max:500';

            $rowNum = $index + 1;
            $messages["items.{$index}.inventory_type_id.required"] = "Row #{$rowNum}: Inventory type is required.";
            $messages["items.{$index}.sub_product_id.required"]    = "Row #{$rowNum}: Product is required.";
            $messages["items.{$index}.size_id.required"]           = "Row #{$rowNum}: Size is required.";
            $messages["items.{$index}.quantity.required"]          = "Row #{$rowNum}: Quantity is required.";
            $messages["items.{$index}.quantity.not_in"]            = "Row #{$rowNum}: Quantity cannot be 0.";
            $messages["items.{$index}.reason.required"]            = "Row #{$rowNum}: Reason is required.";
        }

        $validator = \Illuminate\Support\Facades\Validator::make(['items' => $items], $rules, $messages);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $processedCount = DB::transaction(function () use ($items) {
                $count = 0;
                foreach ($items as $index => $itemData) {
                    $inventoryTypeId = (int) $itemData['inventory_type_id'];
                    $subProductId    = (int) $itemData['sub_product_id'];
                    $sizeId          = (int) $itemData['size_id'];
                    $colorMasterId   = !empty($itemData['color_master_id']) ? (int) $itemData['color_master_id'] : null;
                    $quantity        = (int) $itemData['quantity'];
                    $reason          = trim($itemData['reason']);

                    $rowNum = $index + 1;
                    $subProd = SubProduct::find($subProductId);
                    $prodLabel = $subProd ? $subProd->product_name : "Product #{$subProductId}";

                    // Find the stock row
                    $query = MasterStock::where('sub_product_id', $subProductId)
                        ->where('inventory_type_id', $inventoryTypeId)
                        ->where('size_id', $sizeId);

                    if ($colorMasterId !== null) {
                        $query->where('color_master_id', $colorMasterId);
                    } else {
                        $query->whereNull('color_master_id');
                    }

                    /** @var MasterStock|null $stock */
                    $stock = $query->lockForUpdate()->first();

                    $qtyBefore = 0;
                    if ($stock) {
                        $qtyBefore = (int) $stock->stock_qty;
                        $qtyAfter  = $qtyBefore + $quantity;

                        if ($qtyAfter < 0) {
                            throw new \RuntimeException(
                                "Row #{$rowNum} ({$prodLabel}): Cannot remove {$quantity} units. Current stock is only {$qtyBefore}."
                            );
                        }

                        // Update stock
                        $stock->stock_qty = $qtyAfter;
                        $stock->save();
                    } else {
                        if ($quantity < 0) {
                            throw new \RuntimeException(
                                "Row #{$rowNum} ({$prodLabel}): Cannot remove {$quantity} units. There is no stock available to deduct."
                            );
                        }

                        $qtyAfter  = $qtyBefore + $quantity;
                        $stock = InventoryStockFacade::addStock([
                            'inventory_type_id' => $inventoryTypeId,
                            'sub_product_id'    => $subProductId,
                            'size_id'           => $sizeId,
                            'color_master_id'   => $colorMasterId,
                            'stock_qty'         => $quantity,
                        ]);
                    }
                    
                    $adjPayload = [
                        'inventory_type_id' => $inventoryTypeId,
                        'sub_product_id'    => $subProductId,
                        'size_id'           => $sizeId,
                        'color_master_id'   => $colorMasterId,
                        'quantity'          => $quantity,
                        'reason'            => $reason,
                    ];

                    $stockAdjustment = InventoryStockFacade::addStockAdjustment($adjPayload, $stock);

                    // Get or create transaction type
                    if ($quantity > 0) {
                        $transactionTypeId = InventoryNoteFacade::getTransactionTypeId('adjustment_add');
                    } else {
                        $transactionTypeId = InventoryNoteFacade::getTransactionTypeId('adjustment_deduct');
                    }

                    // Log the transaction
                    InventoryNoteFacade::logTransaction(
                        $transactionTypeId,
                        $stock,
                        $qtyBefore,
                        $qtyAfter,
                        $quantity,
                        $stockAdjustment->id,
                        'stock_adjustments',
                        $reason
                    );

                    $count++;
                }

                return $count;
            });

            $msg = $processedCount === 1
                ? 'Stock adjusted successfully.'
                : "{$processedCount} stock adjustments completed successfully.";

            $inventoryTypeIds = array_values(array_unique(array_filter(array_map(
                fn ($row) => (int) ($row['inventory_type_id'] ?? 0),
                $items
            ))));

            try {
                app_Notify()->sendNotification('key_stock_adjustment_created', [
                    '{performed_by}' => auth()->user()->name ?? 'Staff',
                    '{count}'        => (string) $processedCount,
                ], [
                    'inventory_type_ids' => $inventoryTypeIds,
                    'actor_user_id'      => auth()->id(),
                    'category'           => 'stock_adjustment',
                    'action_url'         => route('stock_adjustment'),
                ]);
            } catch (\Throwable $e) {
                \Log::error("Failed to send stock adjustment notification: " . $e->getMessage());
            }

            try {
                $inventoryTypeNames = !empty($inventoryTypeIds)
                    ? InventoryType::whereIn('id', $inventoryTypeIds)->pluck('name')->filter()->implode(', ')
                    : '';

                $addedCount = 0;
                $deductedCount = 0;
                $reasons = [];
                foreach ($items as $row) {
                    $qtyVal = (int) ($row['quantity'] ?? 0);
                    if ($qtyVal > 0) {
                        $addedCount++;
                    } elseif ($qtyVal < 0) {
                        $deductedCount++;
                    }
                    $rowReason = trim((string) ($row['reason'] ?? ''));
                    if ($rowReason !== '' && !in_array($rowReason, $reasons, true)) {
                        $reasons[] = $rowReason;
                    }
                }

                $summaryParts = [];
                if ($addedCount > 0) {
                    $summaryParts[] = "{$addedCount} Added";
                }
                if ($deductedCount > 0) {
                    $summaryParts[] = "{$deductedCount} Deducted";
                }
                $adjustmentSummary = !empty($summaryParts) ? implode(' / ', $summaryParts) : "{$processedCount} Item(s)";
                $adjustmentReason = empty($reasons)
                    ? 'No reason provided'
                    : (count($reasons) === 1
                        ? $reasons[0]
                        : implode('; ', array_slice($reasons, 0, 3)) . (count($reasons) > 3 ? '...' : ''));

                email_Notify()->sendEmailFromTemplate('key_email_stock_adjustment_created', [
                    'count'             => (string) $processedCount,
                    'performedBy'       => auth()->user()->name ?? 'Staff',
                    'inventoryType'     => $inventoryTypeNames !== '' ? $inventoryTypeNames : 'N/A',
                    'adjustmentSummary' => $adjustmentSummary,
                    'adjustmentReason'  => $adjustmentReason,
                    'adjustedAt'        => now()->format('m/d/Y, h:i a'),
                    'actionUrl'         => route('stock_adjustment'),
                    'additional_to'     => email_Notify()->getInventoryStaffEmails($inventoryTypeIds),
                ]);
            } catch (\Throwable $emailEx) {
                \Log::error("Failed to send stock adjustment email notification: " . $emailEx->getMessage());
            }

            return response()->json([
                'status'  => 'success',
                'message' => $msg,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Search sub-products (AJAX, for Select2 filter on index table).
     */
    public function searchSubProducts(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search', '');

        $query = SubProduct::where('active', 1);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('sub_product_no', 'like', "%{$search}%");
            });
        }

        $subProducts = $query->orderBy('product_name')->limit(30)->get();

        $results = $subProducts->map(function ($sp) {
            return [
                'id'   => $sp->id,
                'text' => $sp->product_name . ($sp->sub_product_no ? ' (' . $sp->sub_product_no . ')' : ''),
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function searchColors(Request $request)
    {
        if (!auth()->user()->can('manage stock adjustment')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search', '');

        $query = ColorMaster::query();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pantone_code', 'like', "%{$search}%")
                  ->orWhere('hex', 'like', "%{$search}%");
            });
        }

        $colors = $query->orderBy('pantone_code')->limit(30)->get();

        $results = $colors->map(function ($color) {
            return [
                'id'   => $color->id,
                'text' => $color->pantone_code ?? $color->hex ?? 'Color #' . $color->id,
                'hex'  => $color->hex,
            ];
        });

        return response()->json(['results' => $results]);
    }
}
