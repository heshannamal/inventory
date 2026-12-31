<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainCategoryDbModel;
use App\Models\SportDbModel;
use App\Models\ProductCategoryDbModel;

use Illuminate\Support\Facades\DB;
// Product related models (SECOND DB)
use App\Models\ProductDbModel;
use App\Models\SubProductDbModel;
use App\Models\ProductMainCategoryDbModel;
use App\Models\ProductSportDbModel;
use App\Models\ProductCategoryListDbModel;
use App\Models\ProductImageDbModel;
use App\Models\ProductEmbellishmentTypeDbModel;
use App\Models\SubProductImageDbModel;
use App\Models\SizeDbModel;
use App\Models\ProductAttributeDbModel;
use App\Models\SubProductColorDbModel;
use App\Models\ColorMasterDbModel;
use App\Models\FabricDbModel;
use App\Models\AttributeDbModel;
use App\Models\EmbellishmentTypeDbModel;
use App\Models\ProductTaglineListDbModel;
use App\Models\ProductTaglineDbModel;
use App\Models\ProductFitDbModel;
use App\Models\MasterFitDbModel;
use App\Models\SalesChannelSubProduct;
use App\Models\MasterStock;
use App\Models\PosDraft;
use App\Models\PosDraftItem;
use App\Models\User;
use App\Models\PosOrder;
use App\Models\Order;
use App\Models\PosOrderItem;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use domain\Facades\OrderFacade\OrderFacade;
use domain\Facades\PaymentFacade\PaymentFacade;

use App\Mail\PosReceiptMail;
use Illuminate\Support\Facades\Mail;

use App\Services\DailyBalanceService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PosController extends Controller
{
    protected $posInventoryId;
    protected $posSalesChannelId;

    public function __construct()
    {
      $this->posInventoryId = config('app.pos_inventory_type_id', 4); // pos channel is 4
      $this->posSalesChannelId = config('app.pos_sales_channel_id', 4); // pos channel is 4
    }

    public function posDashboard(Request $request) {

        $draft = session('draftData');

        $selectedCategory = $request->input('selectedCategory') ?: null;
        $selectedGender   = $request->input('selectedGender')   ?: null;
        $selectedSport    = $request->input('selectedSport')    ?: null;
        $selectedStyle    = $request->input('selectedStyle')    ?: null;

        $selectedGender1 = $selectedGender;

        /* ===============================
        Allowed Sub Products From Main DB
        =============================== */
        $allowed = SalesChannelSubProduct::getInStockForSalesChannel($this->posSalesChannelId);
        $allowedSubProductIds = $allowed['sub_product_ids'];
        $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
        $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

        /* ===============================
        Base Sub Product Query
        =============================== */
        $subProducts = SubProductDbModel::with([
                'productDetails',
                'availableColors' => function ($query) use ($allowedInventoryTypeIds) {
                    $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                },
                'masterStock' => function ($query) use ($allowedInventoryTypeIds) {
                    $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                },
                'masterStock.size',
                'masterStock.color',
            ])
            ->where('active', 1)
            ->whereIn('id', $allowedSubProductIds)
            ->get();

        SalesChannelSubProduct::filterLoadedMasterStocks($subProducts, $inventoryTypesBySubProduct);


        /* ===============================
        Category Filter
        =============================== */
        if ($selectedCategory && $selectedCategory != '5') {

            $productIds = ProductMainCategoryDbModel::where(
                'main_category_id',
                $selectedCategory
            )->pluck('product_id');

            $subProducts = $subProducts->filter(function ($sub) use ($productIds) {
                return $sub->productDetails &&
                    $productIds->contains($sub->productDetails->id);
            });
        }

        /* ===============================
        Gender Filter
        =============================== */
        if ($selectedGender1 && $selectedGender1 !== 'All') {

            $subProducts = $subProducts->filter(function ($sub) use ($selectedGender1) {
                return $sub->productDetails &&
                    in_array($sub->productDetails->gender, [$selectedGender1, 'Uni']);
            });
        }

        /* ===============================
        Sport Filter
        =============================== */
        if ($selectedSport && $selectedSport != '18') {

            $sportProductIds = ProductSportDbModel::whereIn(
                'sport_id',
                [$selectedSport, 18]
            )->pluck('product_id');

            $subProducts = $subProducts->filter(function ($sub) use ($sportProductIds) {
                return $sub->productDetails &&
                    $sportProductIds->contains($sub->productDetails->id);
            });
        }

        /* ===============================
        Style Filter
        =============================== */
        if ($selectedStyle && $selectedStyle !== '0' && $selectedStyle !== 'All') {

            $styleProductIds = ProductCategoryListDbModel::where(
                'product_category_id',
                $selectedStyle
            )->pluck('product_id')->toArray();

            $subProducts = $subProducts->filter(function ($sub) use ($styleProductIds) {
                return $sub->productDetails &&
                    in_array($sub->productDetails->id, $styleProductIds);
            });
        }

        /* ===============================
        Format Data (Sub Products Only)
        =============================== */
        $alldata = [];

        foreach ($subProducts as $sub) {
            $alldata[] = [
                'type' => 'sub_product',
                'data' => $sub,
            ];
        }

        shuffle($alldata);

        /* ===============================
        Dropdown Data
        =============================== */
        $main_categories = MainCategoryDbModel::orderBy('category_name')->get();
        $sports = SportDbModel::where('active', 1)
                    ->orderBy('sport_name')
                    ->get();
        $productCategories = ProductCategoryDbModel::where('active', 1)
                    ->orderBy('product_category_name')
                    ->get();

        return view('pages.pos.dashboard.index', [
            'matchingData'     => $alldata,
            'main_categories'  => $main_categories,
            'sports'           => $sports,
            'productCategories'=> $productCategories,
            'searchValue' => $searchValue ?? '',
            'selectedGender' => $selectedGender ?? '',
            'selectedCategory' => $selectedCategory ?? '',
            'selectedSport' => $selectedSport ?? '',
            'selectedStyle' => $selectedStyle ?? '',
            'draft' => $draft,
        ]);
    }

    public function searchPosProducts(Request $request)
    {
        $search = $request->q;

        /* ===============================
        Normalize Filters
        =============================== */
        $selectedCategory = $request->selectedCategory ?: null;
        $selectedGender   = $request->selectedGender ?: null;
        $selectedSport    = $request->selectedSport ?: null;
        $selectedStyle    = $request->selectedStyle ?: null;

        /* ===============================
        Allowed Sub Products
        =============================== */
        $allowed = SalesChannelSubProduct::getInStockForSalesChannel($this->posSalesChannelId);
        $allowedSubProductIds = $allowed['sub_product_ids'];
        $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
        $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

        /* ===============================
        Base Query
        =============================== */
        $query = SubProductDbModel::with([
                'productDetails',
                'availableColors' => function ($query) use ($allowedInventoryTypeIds) {
                    $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                },
                'masterStock' => function ($query) use ($allowedInventoryTypeIds) {
                    $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
                },
                'masterStock.size',
                'masterStock.color'

            ])
            ->where('active', 1)
            ->whereIn('id', $allowedSubProductIds);

        /* ===============================
        SEARCH FILTER
        =============================== */
        if ($search) {

            $query->whereHas('productDetails', function ($q) use ($search) {

                $q->where(function ($subQ) use ($search) {

                    $subQ->where(
                        'product_name',
                        'LIKE',
                        '%' . $search . '%'
                    )

                    ->orWhere(
                        'show_in_catalog_name',
                        'LIKE',
                        '%' . $search . '%'
                    );
                });
            });
        }

        /* ===============================
        CATEGORY FILTER
        =============================== */
        if ($selectedCategory && $selectedCategory != '5') {

            $productIds = ProductMainCategoryDbModel::where(
                'main_category_id',
                $selectedCategory
            )->pluck('product_id');

            $query->whereHas('productDetails', function ($q) use ($productIds) {

                $q->whereIn('id', $productIds);
            });
        }

        /* ===============================
        GENDER FILTER
        =============================== */
        if ($selectedGender && $selectedGender !== 'All') {

            $query->whereHas('productDetails', function ($q) use ($selectedGender) {

                $q->whereIn('gender', [
                    $selectedGender,
                    'Uni'
                ]);
            });
        }

        /* ===============================
        SPORT FILTER
        =============================== */
        if ($selectedSport && $selectedSport != '18') {

            $sportProductIds = ProductSportDbModel::whereIn(
                'sport_id',
                [$selectedSport, 18]
            )->pluck('product_id');

            $query->whereHas('productDetails', function ($q) use ($sportProductIds) {

                $q->whereIn('id', $sportProductIds);
            });
        }

        /* ===============================
        STYLE FILTER
        =============================== */
        if (
            $selectedStyle &&
            $selectedStyle !== '0' &&
            $selectedStyle !== 'All'
        ) {

            $styleProductIds = ProductCategoryListDbModel::where(
                'product_category_id',
                $selectedStyle
            )->pluck('product_id');

            $query->whereHas('productDetails', function ($q) use ($styleProductIds) {

                $q->whereIn('id', $styleProductIds);
            });
        }

        /* ===============================
        GET RESULTS
        =============================== */
        $subProducts = $query->get();

        SalesChannelSubProduct::filterLoadedMasterStocks($subProducts, $inventoryTypesBySubProduct);

        /* ===============================
        STOCK CHECK
        =============================== */
        $subProducts = $subProducts->map(function ($sub) use ($inventoryTypesBySubProduct) {
            $allowedInvIds = $inventoryTypesBySubProduct[(int) $sub->id] ?? [];
            $stockQty = MasterStock::where(
                'sub_product_id',
                $sub->id
            )->whereIn('inventory_type_id', $allowedInvIds)->sum('stock_qty');

            $sub->stock_qty = $stockQty;

            $sub->is_available = $stockQty > 0;

            $sub->stock_label =
                $stockQty > 0
                    ? 'In Stock'
                    : 'Out of Stock';

            return $sub;
        });

        return response()->json(
            $subProducts->values()
        );
    }

    public function saveDraft(Request $request)
    {
        try {

            $cart = $request->cart;

            if (!$cart || count($cart) === 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Cart is empty'
                ], 422);
            }

            // 🔥 IF draft_id exists → update existing draft
            if ($request->draft_id) {

                $draft = PosDraft::where('id', $request->draft_id)
                    ->where('user_id', auth()->id())
                    ->first();

                if (!$draft) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Draft not found'
                    ], 404);
                }

                // delete old items
                $draft->items()->delete();

            } else {

                // 🔥 create new draft
                $draft = PosDraft::create([
                    'user_id' => auth()->id(),
                    'total_amount' => 0
                ]);
            }

            $grandTotal = 0;

            foreach ($cart as $item) {

                $total = $item['qty'] * $item['price'];
                $grandTotal += $total;

                PosDraftItem::create([
                    'draft_id' => $draft->id,
                    'sub_product_id' => $item['id'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['price'],
                    'total_price' => $total,
                    'size_id' => $item['size_id'] ?? null,
                    'color_id' => $item['color_id'] ?? null,
                ]);
            }

            $draft->update([
                'total_amount' => $grandTotal
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Draft saved successfully',
                'draft_id' => $draft->id // 🔥 important
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function savedDraft()
    {
        $drafts = PosDraft::with('items.productDetails')
            ->orderBy('id', 'asc')
            ->get();

// dd($drafts);

        return view('pages.pos.draft.index', [
            'drafts' => $drafts
        ]);
    }

    public function loadDraft($id)
    {
        $draft = PosDraft::with('items.productDetails')
            ->where('id', $id)
            ->firstOrFail();

        return redirect()->route('posDashboard')
            ->with('draftData', $draft);
    }

    public function posProducts(Request $request)
    {
        /* ===============================
        Normalize filter inputs
        =============================== */
        $selectedCategory = $request->input('selectedCategory') ?: null;
        $selectedGender   = $request->input('selectedGender')   ?: null;
        $selectedSport    = $request->input('selectedSport')    ?: null;
        $selectedStyle    = $request->input('selectedStyle')    ?: null;

        $selectedGender1 = $selectedGender;

        /* ===============================
        Allowed Sub Products From Main DB
        =============================== */
        $allowed = SalesChannelSubProduct::getInStockForSalesChannel($this->posSalesChannelId);
        $allowedSubProductIds = $allowed['sub_product_ids'];
        $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
        $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

        /* ===============================
        Base Sub Product Query
        =============================== */
        $subProducts = SubProductDbModel::with([
            'productDetails',
            'availableColors' => function ($query) use ($allowedInventoryTypeIds) {
                $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
            },
            'masterStock' => function ($query) use ($allowedInventoryTypeIds) {
                $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
            },
            'masterStock.size',
            'masterStock.color',
        ])
            ->where('active', 1)
            ->whereIn('id', $allowedSubProductIds)
            ->get();

        SalesChannelSubProduct::filterLoadedMasterStocks($subProducts, $inventoryTypesBySubProduct);

        /* ===============================
        Category Filter
        =============================== */
        if ($selectedCategory && $selectedCategory != '5') {

            $productIds = ProductMainCategoryDbModel::where(
                'main_category_id',
                $selectedCategory
            )->pluck('product_id');

            $subProducts = $subProducts->filter(function ($sub) use ($productIds) {
                return $sub->productDetails &&
                    $productIds->contains($sub->productDetails->id);
            });
        }

        /* ===============================
        Gender Filter
        =============================== */
        if ($selectedGender1 && $selectedGender1 !== 'All') {

            $subProducts = $subProducts->filter(function ($sub) use ($selectedGender1) {
                return $sub->productDetails &&
                    in_array($sub->productDetails->gender, [$selectedGender1, 'Uni']);
            });
        }

        /* ===============================
        Sport Filter
        =============================== */
        if ($selectedSport && $selectedSport != '18') {

            $sportProductIds = ProductSportDbModel::whereIn(
                'sport_id',
                [$selectedSport, 18]
            )->pluck('product_id');

            $subProducts = $subProducts->filter(function ($sub) use ($sportProductIds) {
                return $sub->productDetails &&
                    $sportProductIds->contains($sub->productDetails->id);
            });
        }

        /* ===============================
        Style Filter
        =============================== */
        if ($selectedStyle && $selectedStyle !== '0' && $selectedStyle !== 'All') {

            $styleProductIds = ProductCategoryListDbModel::where(
                'product_category_id',
                $selectedStyle
            )->pluck('product_id')->toArray();

            $subProducts = $subProducts->filter(function ($sub) use ($styleProductIds) {
                return $sub->productDetails &&
                    in_array($sub->productDetails->id, $styleProductIds);
            });
        }

        /* ===============================
        Format Data (Sub Products Only)
        =============================== */
        $alldata = [];

        foreach ($subProducts as $sub) {
            $alldata[] = [
                'type' => 'sub_product',
                'data' => $sub,
            ];
        }

        shuffle($alldata);

        /* ===============================
        Dropdown Data
        =============================== */
        $main_categories = MainCategoryDbModel::orderBy('category_name')->get();
        $sports = SportDbModel::where('active', 1)
                    ->orderBy('sport_name')
                    ->get();
        $productCategories = ProductCategoryDbModel::where('active', 1)
                    ->orderBy('product_category_name')
                    ->get();

        return view('pages/pos/products/index', [
            'matchingData'     => $alldata,
            'main_categories'  => $main_categories,
            'sports'           => $sports,
            'productCategories'=> $productCategories,
            'searchValue' => $searchValue ?? '',
            'selectedGender' => $selectedGender ?? '',
            'selectedCategory' => $selectedCategory ?? '',
            'selectedSport' => $selectedSport ?? '',
            'selectedStyle' => $selectedStyle ?? '',
        ]);
    }


    public function posCustomer()
    {
        $users = User::where('is_pos_customer', 1)
            ->where('is_active', 1)
            ->get();

// dd($drafts);

        return view('pages.pos.user.index', [
            'users' => $users
        ]);
    }

    public function createPosCustomers(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'mobile' => 'required',
            'email' => 'required'
        ]);

        $customer = User::create([
            'name' => trim($request->first_name . ' ' . $request->last_name),
            'email' => $request->email,
            'mobile' => $request->mobile,
            'is_pos_customer' => 1,
            'password' => bcrypt(Str::random(10)),
            'inventory_id' => $this->posInventoryId
        ]);

        // Send POS customer welcome email via Encore email_Notify template system
        try {
            email_Notify()->sendEmailFromTemplate('key_email_pos_customer_welcome', [
                'customerName' => $customer->name,
                'customerEmail' => $customer->email,
                'customerMobile' => $customer->mobile ?? '',
                'additional_to' => [$customer->email],
            ]);
        } catch (\Throwable $e) {
            Log::error("Failed to send POS customer welcome email for user ID {$customer->id}: " . $e->getMessage());
        }

        return response()->json(['status' => true]);
    }

    public function getPosCustomerDetails($id)
    {
        $user = User::where('is_pos_customer', 1)
            ->where('is_active', 1)
            ->where('id', $id)
            ->first();

        return response()->json($user);
    }

    public function updatePosCustomers(Request $request)
    {
        $user = User::findOrFail($request->id);

        $user->update([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'is_pos_customer' => 1,
            'password' => bcrypt(Str::random(10)),
            'inventory_id' => $this->posInventoryId
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Customer updated successfully'
        ]);
    }

    public function placePosOrder(Request $request)
    {
        try {

            // =========================
            // DAILY SYSTEM CHECK
            // =========================

            if (!DailyBalanceService::isSystemOpen()) {

                return response()->json([
                    'status' => false,
                    'message' => 'System is closed. Please open the day first.'
                ], 403);
            }

            $request->validate([

                'cart' => 'required|array|min:1',

            ]);

            // =========================
            // WALK IN USER
            // =========================
            $walkInUser = User::where(
                'name',
                'Walk In'
            )->first();

            if (!$walkInUser) {

                throw new \Exception(
                    'Walk In user not found'
                );
            }

            // =========================
            // MERGE EXTRA DATA
            // =========================
            $request->merge([

                'user_id' => $walkInUser->id,

                'inventory_type_id' => $this->posInventoryId,

                'sales_channel_id' => $this->posSalesChannelId,

                'fulfillment_status' => 1,

                'shipping_method_id' => 1,

                'payment_method_id' =>
                    $request->payment_method == 'card'
                        ? 2
                        : 1,

                'inventory_transaction_id' =>
                    InventoryNoteFacade::getTransactionTypeId(
                        'pos_sale'
                    )

            ]);

            DB::beginTransaction();

            // =========================
            // STORE ORDER
            // =========================
            $order = OrderFacade::storePosOrder(
                $request->all()
            );

            DB::commit();

            // Send in-app notification for new POS order
            try {
                app_Notify()->sendNotification('key_new_pos_order', [
                    '{order_no}'     => str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                    '{cashier_name}' => auth()->user()->name ?? 'POS User',
                    '{order_total}'  => number_format((float) ($order->invoice_total ?? $order->sub_total ?? 0), 2),
                    '{items_count}'  => (string) ($order->items_count ?? 0),
                ], [
                    'order_id'          => $order->id,
                    'inventory_type_id' => $order->inventory_type_id,
                    'actor_user_id'     => auth()->id(),
                    'category'          => 'pos',
                    'action_url'        => route('pos'),
                ]);
            } catch (\Throwable $e) {
                Log::error("Failed to send POS order notification for order ID {$order->id}: " . $e->getMessage());
            }

            // Send POS order staff email notification via Encore email_Notify system
            try {
                email_Notify()->sendEmailFromTemplate('key_email_pos_order_placed', [
                    'orderId' => $order->id,
                    'skip_order_customer_email' => true,
                    'cashierName' => auth()->user()->name ?? 'POS User',
                    'actionUrl' => route('pos'),
                    'additional_to' => email_Notify()->getPosStaffEmails(),
                ]);
            } catch (\Throwable $e) {
                Log::error("Failed to send POS order email notification for order ID {$order->id}: " . $e->getMessage());
            }

            // =========================
            // LOAD RELATIONS
            // =========================

            $order = Order::with([
                'orderItems',
                'orderItems.subProduct',
                'orderItems.subProduct.productDetails',
                'orderItems.sizeDetail',
                'orderItems.colorDetail',
            ])->find($order->id);


            return response()->json([

                'status' => true,

                'message' => 'Order placed successfully',

                'order_id' => $order->id,

                'order' => $order

            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([

                'status' => false,

                'message' => $e->getMessage()

            ], 500);
        }
    }

    public function searchBarcode(Request $request)
{
    $barcode = trim($request->barcode);

    if (!$barcode) {

        return response()->json([
            'success' => false,
            'message' => 'Barcode is required'
        ]);
    }

    $subProductNo = null;
    $subProductId = null;
    $sizeId = null;
    $colorMasterId = null;

    /*
    |--------------------------------------------------------------------------
    | NEW NUMERIC BARCODE
    |--------------------------------------------------------------------------
    | Example:
    | 03101071333
    |
    | 031  -> PRO-31
    | 01   -> .1
    | 07   -> size_id
    | 1333 -> color_master_id
    |--------------------------------------------------------------------------
    */

    if (preg_match('/^\d{11}$/', $barcode)) {

        $productPart = substr($barcode, 0, 3);
        $variantPart = substr($barcode, 3, 2);

        $sizePart = substr($barcode, 5, 2);
        $colorPart = substr($barcode, 7, 4);

        $productNo = intval($productPart);
        $variantNo = intval($variantPart);

        $subProductNo =
            'PRO-' . $productNo . '.' . $variantNo;

        $sizeId = intval($sizePart);

        $colorMasterId = intval($colorPart);

        $tempSubProduct = SubProductDbModel::where(
            'sub_product_no',
            $subProductNo
        )->first();

        if (!$tempSubProduct) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

        $subProductId = $tempSubProduct->id;
    }

    /*
    |--------------------------------------------------------------------------
    | OLD BARCODE
    |--------------------------------------------------------------------------
    | PRO-31.1-P61-S7-C1333
    |--------------------------------------------------------------------------
    */

    elseif (str_contains($barcode, 'PRO-')) {

        $parts = explode('-', $barcode);

        if (count($parts) < 3) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid barcode format'
            ]);
        }

        $subProductNo =
            $parts[0] . '-' . $parts[1];

        foreach ($parts as $part) {

            if (
                preg_match(
                    '/^P(\d+)$/',
                    $part,
                    $matches
                )
            ) {

                $subProductId =
                    (int)$matches[1];
            }

            if (
                preg_match(
                    '/^S(\d+)$/',
                    $part,
                    $matches
                )
            ) {

                $sizeId =
                    (int)$matches[1];
            }

            if (
                preg_match(
                    '/^C(\d+)$/',
                    $part,
                    $matches
                )
            ) {

                $colorMasterId =
                    (int)$matches[1];
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHORT FORMAT
    |--------------------------------------------------------------------------
    | 61
    | 61 7
    | 61 7 1333
    |--------------------------------------------------------------------------
    */

    elseif (
        preg_match(
            '/^\d+(\s+\d+){0,2}$/',
            $barcode
        )
    ) {

        $parts = preg_split(
            '/\s+/',
            $barcode
        );

        $subProductId =
            (int)$parts[0];

        if (isset($parts[1])) {

            $sizeId =
                (int)$parts[1];
        }

        if (isset($parts[2])) {

            $colorMasterId =
                (int)$parts[2];
        }

        $tempSubProduct =
            SubProductDbModel::find(
                $subProductId
            );

        if (!$tempSubProduct) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

        $subProductNo =
            $tempSubProduct->sub_product_no;
    }

    else {

        return response()->json([
            'success' => false,
            'message' => 'Invalid barcode format'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE PRODUCT ID
    |--------------------------------------------------------------------------
    */

    if (!$subProductId) {

        return response()->json([
            'success' => false,
            'message' => 'Invalid Product ID'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ALLOWED PRODUCTS
    |--------------------------------------------------------------------------
    */

    $allowed = SalesChannelSubProduct::getInStockForSalesChannel($this->posSalesChannelId, false, (int) $subProductId);
    $allowedSubProductIds = $allowed['sub_product_ids'];
    $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
    $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

    /*
    |--------------------------------------------------------------------------
    | GET PRODUCT
    |--------------------------------------------------------------------------
    */

    $subProduct =
        SubProductDbModel::with([
            'productDetails',
            'availableColors' => function ($query) use ($allowedInventoryTypeIds) {
                $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
            },
            'masterStock' => function ($query) use ($allowedInventoryTypeIds) {
                $query->whereIn('inventory_type_id', $allowedInventoryTypeIds);
            },
            'masterStock.size',
            'masterStock.color'
        ])
        ->where('active', 1)
        ->whereIn(
            'id',
            $allowedSubProductIds
        )
        ->where(
            'id',
            $subProductId
        )
        ->where(
            'sub_product_no',
            $subProductNo
        )
        ->first();

    if (!$subProduct) {

        return response()->json([
            'success' => false,
            'message' =>
                'Product not allowed for this sales channel'
        ]);
    }

    SalesChannelSubProduct::filterLoadedMasterStocks([$subProduct], $inventoryTypesBySubProduct);

    /*
    |--------------------------------------------------------------------------
    | FIND MATCHING STOCK
    |--------------------------------------------------------------------------
    */

    $stockQuery =
        MasterStock::with([
            'size',
            'color'
        ])
        ->where(
            'sub_product_id',
            $subProductId
        )
        ->whereIn(
            'inventory_type_id',
            $allowedInventoryTypeIds
        )
        ->where(
            'stock_qty',
            '>',
            0
        );

    if (!empty($sizeId)) {

        $stockQuery->where(
            'size_id',
            $sizeId
        );
    }

    if (!empty($colorMasterId)) {

        $stockQuery->where(
            'color_master_id',
            $colorMasterId
        );
    }

    $stock =
        $stockQuery->first();

    if (!$stock) {

        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSE
    |--------------------------------------------------------------------------
    */

    return response()->json([

        'success' => true,

        'product' => [

            'id' => $subProduct->id,

            'cart_key' =>
                $subProduct->id . '_' . $stock->id,

            'barcode' => $barcode,

            'name' =>
                $subProduct->product_name ?? 'N/A',

            'img' =>
                $subProduct->mockup_img_1
                ? asset(
                    'assets/' .
                    $subProduct->mockup_img_1
                )
                : asset(
                    'assets/img/products/default_product.png'
                ),

            'price' =>
                $stock->unit_price ?? 0,

            'qty' => 1,

            'stock' =>
                $stock->stock_qty ?? 0,

            'size_name' =>
                $stock->size->size_name ?? null,

            'color_name' =>
                $stock->color->hex ?? null,

            'size_id' =>
                $stock->size_id ?? null,

            'color_master_id' =>
                $stock->color_master_id ?? null,

            'matched_stock' =>
                $stock,

            'subProduct' => [

                'id' =>
                    $subProduct->id,

                'productDetails' =>
                    $subProduct->productDetails,

                'master_stock' =>
                    $stock
            ]
        ]
    ]);
}

public function barcodeSuggestions(Request $request)
{
    $keyword = $request->keyword;
    $allowed = SalesChannelSubProduct::getInStockForSalesChannel($this->posSalesChannelId);
    $allowedSubProductIds = $allowed['sub_product_ids'];
    $allowedInventoryTypeIds = $allowed['inventory_type_ids'];
    $inventoryTypesBySubProduct = $allowed['inventory_types_by_sub_product'];

    $stocks = MasterStock::with([
            'subProduct'
        ])
        ->whereIn('sub_product_id', $allowedSubProductIds)
        ->whereIn('inventory_type_id', $allowedInventoryTypeIds)
        ->where('stock_qty', '>', 0)
        ->where(function($q) use ($keyword){

            $q->where('barcode', 'like', "%{$keyword}%")
              ->orWhere('sub_product_id', 'like', "%{$keyword}%")
              ->orWhereHas('subProduct', function($sq) use ($keyword){

                    $sq->where(
                        'product_name',
                        'like',
                        "%{$keyword}%"
                    );
              });

        })
        ->get()
        ->filter(function ($stock) use ($inventoryTypesBySubProduct) {
            $allowedInvIds = $inventoryTypesBySubProduct[(int) $stock->sub_product_id] ?? [];
            return in_array((int) $stock->inventory_type_id, $allowedInvIds, true);
        })
        ->take(10)
        ->values();

    return response()->json([

        'products' => $stocks->map(function($stock){

            return [

                'barcode' =>
                    $stock->barcode,

                'product_name' =>
                    $stock->subProduct->product_name ?? ''
            ];
        })

    ]);
}

public function sendEBill(Request $request)
{
    try {

        $request->validate([
            'email' => 'required|email',
            'order_id' => 'required|integer'
        ]);

        $order = Order::with(
            'orderItems',
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns'
        )->findOrFail($request->order_id);

        $sent = email_Notify()->sendEmailFromTemplate('key_email_pos_order_ebill', [
            'orderId' => $order->id,
            'skip_order_customer_email' => true,
            'customer_email_override' => $request->email,
            'additional_to' => [$request->email],
        ]);

        if (!$sent) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send E-Bill email. Please check email template & mail configuration.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'E-Bill sent successfully',
            'order'=> $order
        ]);

    } catch (\Exception $e) {

        Log::error("Failed to send POS E-Bill for order ID {$request->order_id}: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

    public function getPosSalesTaxRate()
    {
        try {
            $address = '891 4th St';
            $street = 'San Rafael';
            $city = 'California';
            $state = 'California';
            $postalCode = '94901';
            $country = 'United States';

            $streetAddress = $address . ', ' . $street;
            $fullAddress = implode(', ', [$address, $street, $city, $state, $postalCode, $country]);

            $taxData = PaymentFacade::getSalesTaxFromCdtfa($streetAddress, $city, $postalCode, $fullAddress);

            return response()->json($taxData);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'tax_rate' => 0,
                'tax_percentage' => '0%',
            ], 500);
        }
    }

}
