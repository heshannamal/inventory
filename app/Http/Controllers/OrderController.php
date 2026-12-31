<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\SalesChannel;
use App\Models\ShopifyOrderMatch;
use Illuminate\Support\Facades\Schema;
use App\Traits\OrderHelper;
use App\Traits\UserHelper;
use Illuminate\Support\Facades\DB;
use domain\Facades\OrderFacade\OrderFacade;
use domain\Facades\InventoryFacade\InventoryTypeFacade;
use domain\Facades\UserFacade\CustomerFacade;
use App\Models\ShippingMethod;
use App\Models\PaymentMethod;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use domain\Facades\PaymentFacade\PaymentFacade;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use OrderHelper;
    use UserHelper;
    
    protected $encoreCustomeInventoryId;
    protected $encoreCustomSalesChannelId;
    protected $encoreLacroseInventoryId;
    protected $encoreLacroseSalesChannelId;
    protected $shopInventoryId;
    protected $shopSalesChannelId;

    public function __construct()
    {
      $this->encoreCustomeInventoryId = config('app.encore_custom_inventory_type_id', 2); // encore custom inventory type is 2  
      $this->encoreCustomSalesChannelId = config('app.encore_custom_sales_channel_id', 2); // encore custom channel is 2
      $this->encoreLacroseInventoryId = config('app.encore_lacrose_inventory_type_id', 3); // encore custom channel is 3 
      $this->encoreLacroseSalesChannelId = config('app.encore_lacrose_sales_channel_id', 3); // encore custom channel is 3
      $this->shopInventoryId = config('app.pos_inventory_type_id', 4); // shop channel is 4
      $this->shopSalesChannelId = config('app.pos_sales_channel_id', 4); // shop channel is 4
    }

    public function orders(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            $odHelper = $this;
            $salesChannels = SalesChannel::orderBy('name')->where('is_active', 1)->get();
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            $shippingMethods = ShippingMethod::where('is_active', 1)->get();
            return view('pages.orders.index', compact('odHelper', 'salesChannels', 'inventoryTypes', 'shippingMethods'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function posOrders(Request $request)
    {
        if (auth()->user()->can('manage pos orders')) {
            $odHelper = $this;
            $salesChannels = SalesChannel::orderBy('name')->where('is_active', 1)->get();
            $inventoryTypes = InventoryTypeFacade::getAllActiveTypes();
            $shippingMethods = ShippingMethod::where('is_active', 1)->get();
            $posSalesChannelId = $this->shopSalesChannelId;  
            return view('pages.orders.pos_order_index', compact('odHelper', 'salesChannels', 'inventoryTypes', 'shippingMethods', 'posSalesChannelId'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getOrders(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $orders = OrderFacade::getOrdersForApi($request);

                // Shopify order matches are created only for imported POS orders.
                // Look up the current page in one query, not once per order.
                $shopifyPosOrderIds = [];
                if (Schema::hasTable('shopify_order_matches')) {
                    $shopifyPosOrderIds = array_fill_keys(
                        ShopifyOrderMatch::whereIn('order_id', $orders->getCollection()->pluck('id')->all())
                            ->pluck('order_id')->all(),
                        true
                    );
                }

                $data = [];
                foreach ($orders as $order) {
                    // Payment status HTML
                    $paymentStatusMap = [
                        0 => ['label' => 'Not Paid',       'class' => 'withdrawn_card'],
                        1 => ['label' => 'Paid',           'class' => 'paid_card'],
                        2 => ['label' => 'Partially Paid', 'class' => 'unfulfilled_card'],
                        3 => ['label' => 'Refunded',       'class' => 'withdrawn_card'],
                    ];
                    $ps = $paymentStatusMap[$order->payment_status] ?? ['label' => 'Unknown', 'class' => 'pending_card'];

                    // Fulfillment status HTML
                    $fulfillmentStatusMap = [
                        0 => ['label' => 'Unfulfilled', 'class' => 'unfulfilled_card'],
                        1 => ['label' => 'Fulfilled',   'class' => 'paid_card'],
                    ];
                    $fs = $fulfillmentStatusMap[$order->fulfillment_status] ?? ['label' => 'Unknown', 'class' => 'pending_card'];

                    $isShopifyPos = isset($shopifyPosOrderIds[$order->id]);
                    $hasShipment = !empty($order->shippingLabel);
                    $shipmentStatusHtml = $isShopifyPos
                        ? '<span class="paid_card" title="Shopify POS pickup"><i class="fa fa-check-circle me-1"></i>Not Required</span>'
                        : ($hasShipment
                            ? '<span class="paid_card"><i class="fa fa-check-circle me-1"></i>Created</span>'
                            : '<span class="withdrawn_card"><i class="fa fa-times-circle me-1"></i>Not Created</span>');

                    $hasReturns = $order->has_returns;
                    $returnBadgeHtml = '';
                    if (($order->return_status ?? 'none') === 'full') {
                        $returnBadgeHtml = ' <span class="badge bg-danger ms-1" style="font-size:10px;">Returned</span>';
                    } elseif (($order->return_status ?? 'none') === 'partial') {
                        $returnBadgeHtml = ' <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">Partial Return</span>';
                    } elseif (($order->return_status ?? 'none') === 'exchanged') {
                        $returnBadgeHtml = ' <span class="badge bg-info text-dark ms-1" style="font-size:10px;">Exchanged</span>';
                    }

                    $shopifyPosBadgeHtml = $isShopifyPos
                        ? ' <span class="badge bg-success ms-1" style="font-size:10px;">Shopify POS</span>'
                        : '';

                    $subTotalHtml = $hasReturns
                        ? '<strong>' . number_format($order->net_invoice_total, 2) . '</strong>'
                            . '<br><small class="text-muted">Sale: ' . number_format((float) $order->invoice_total, 2)
                            . ((float) ($order->refunded_amount ?? 0) > 0 ? ' | Ref: -' . number_format((float) $order->refunded_amount, 2) : '')
                            . '</small>'
                        : number_format((float) $order->sub_total, 2);

                    $itemsCountHtml = $hasReturns
                        ? $order->net_items_count . ' items <small class="text-muted">(Ret: ' . (int) ($order->returned_items_count ?? 0) . ')</small>'
                        : $order->items_count . ' items';

                    $data[] = [
                        'id'                  => $order->id,
                        'order_number'        => '#' . $this->order_number($order->id) . $shopifyPosBadgeHtml . $returnBadgeHtml,
                        'date'                => $this->order_date($order->created_at, 'd M, Y'),
                        'sales_channel'       => $order->salesChannel->name ?? '',
                        'customer'            => $order->userDetails->email ?? '',
                        'sub_total'           => $subTotalHtml,
                        'items_count'         => $itemsCountHtml,
                        'payment_status_html' => '<span class="' . $ps['class'] . '">' . $ps['label'] . '</span>',
                        'fulfillment_status_html' => '<span class="' . $fs['class'] . '">' . $fs['label'] . '</span>',
                        'delivery_method'     => $order->shippingMethodDetail->name ?? '',
                        'has_shipment'        => $hasShipment,
                        'is_shopify_pos'      => $isShopifyPos,
                        'can_create_shipment' => !$isShopifyPos && !$hasShipment,
                        'shipping_label_id'   => $order->shippingLabel->id ?? null,
                        'shipment_status_html'=> $shipmentStatusHtml,
                    ];
                }

                return response()->json([
                    'data'         => $data,
                    'total'        => $orders->total(),
                    'current_page' => $orders->currentPage(),
                    'last_page'    => $orders->lastPage(),
                ]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function getOrderById($id)
    {
        $order = OrderFacade::getOrderById($id);
        $odHelper = $this;
        return view('pages.orders.partials.order_details_modal_body', compact('order', 'odHelper'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $request->validate([
                    'user_id' => 'required|integer|exists:users,id',
                    // 'inventory_type_id' => 'required|integer|exists:inventory_types,id',
                    // 'sales_channel_id' => 'required|integer|exists:sales_channels,id',
                    // 'payment_status' => 'required|integer|in:0,1,2,3',
                    'payment_method_id' => 'required|integer|exists:payment_methods,id',
                    // 'fulfillment_status' => 'required|integer|in:0,1',
                    'shipping_method_id' => 'required|integer|exists:shipping_methods,id',
                    // 'shipping_address' => 'nullable|string|max:255',
                    // 'shipping_street' => 'nullable|string|max:255',
                    // 'shipping_city' => 'nullable|string|max:255',
                    // 'shipping_state' => 'nullable|string|max:255',
                    // 'shipping_country' => 'nullable|string|max:255',
                    // 'shipping_postal_code' => 'nullable|string|max:255',
                    'sub_total' => 'nullable|numeric|min:0',
                    'sales_tax_rate' => 'nullable|numeric|min:0',
                    'sales_tax' => 'nullable|numeric|min:0',
                    'shipping_fee_rate' => 'nullable|numeric|min:0',
                    'shipping_fee' => 'nullable|numeric|min:0',
                    'invoice_total' => 'nullable|numeric|min:0',
                    'processing_fee' => 'nullable|numeric|min:0',
                    'amount_to_pay' => 'nullable|numeric|min:0',
                    'items' => 'required|array|min:1',
                    // 'items.*.product_id' => 'required|integer|min:1',
                    'items.*.sub_product_id' => 'required|integer|min:1',
                    'items.*.size_id' => 'required|integer|min:1',
                    'items.*.color_master_id' => 'nullable|integer|min:1',
                    'items.*.quantity' => 'required|integer|min:1',
                    'items.*.unit_price' => 'required|numeric|min:0',
                ]);

                DB::beginTransaction();
                $request->merge(['inventory_type_id' => $this->shopInventoryId]);
                $request->merge(['sales_channel_id' => $this->shopSalesChannelId]);
                $request->merge(['inventory_transfer_id' => InventoryNoteFacade::getTransactionTypeId('shop_purchase')]);
                if($request->shipping_method_id == 1){
                    $fulfilmentStatus = 1;
                }else{
                    $fulfilmentStatus = 0;
                }
                $request->merge(['fulfillment_status' => $fulfilmentStatus]);
                $order = OrderFacade::storeOrder($request->all());

                DB::commit();

                // Send order confirmation & receipt email to the customer and passive template users
                try {
                    email_Notify()->sendEmailFromTemplate('key_order_confirmation_customer', [
                        'orderId' => $order->id,
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send order success email for order ID {$order->id}: " . $e->getMessage());
                }

                // Send in-app notification for new shop order
                try {
                    app_Notify()->sendNotification('key_new_shop_order', [
                        '{order_no}'    => str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                        '{created_by}'  => auth()->user()->name ?? 'Staff',
                        '{order_total}' => number_format((float) ($order->invoice_total ?? $order->sub_total ?? 0), 2),
                        '{items_count}' => (string) ($order->items_count ?? 0),
                    ], [
                        'order_id'          => $order->id,
                        'inventory_type_id' => $order->inventory_type_id,
                        'actor_user_id'     => auth()->id(),
                        'category'          => 'order',
                        'action_url'        => route('orders'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error("Failed to send new shop order notification for order ID {$order->id}: " . $e->getMessage());
                }

                return redirect()->route('orders')->with('success', 'Order created successfully!');
            } catch (\Illuminate\Validation\ValidationException $e) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            } catch (\Throwable $th) {
                DB::rollBack();
                return redirect()->back()->with('error', $th->getMessage())->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    // public function storeEncoreCustomOrder(Request $request)
    // {
    //     try {
    //         $request->merge(['inventory_type_id' => $this->encoreCustomeInventoryId]);
    //         $request->merge(['sales_channel_id' => $this->encoreCustomSalesChannelId]);
    //         $request->merge(['inventory_transaction_id' => InventoryNoteFacade::getTransactionTypeId('online_purchase')]);
    //         $request->merge(['fulfillment_status' => 0]);
    //         $request->merge(['shipping_method_id' => 2]);
    //         $request->merge(['payment_method_id' => 2]);
    //         $request->merge(['user_id' => auth()->user()->id]);

    //         // check card availability
    //         $payment = PaymentFacade::checkCardAvailability($request->all());
    //         if($payment['status'] == 'error'){
    //             return redirect()->back()->with('error', $payment['message']);
    //         }
    //         DB::beginTransaction();

    //         // store order
    //         $order = OrderFacade::storeOnlineOrder($request->all());
            
    //         // proceed online payment
    //         $payment = PaymentFacade::proceedOnlinePayment($request->all(), $order);
    //         if($payment['status'] == 'error'){
    //             return redirect()->back()->with('error', $payment['message']);
    //         }

    //         DB::commit();

    //         // Send order confirmation & receipt email to the customer and passive template users
    //         try {
    //             email_Notify()->sendEmailFromTemplate('key_order_confirmation_customer', [
    //                 'orderId' => $order->id,
    //             ]);
    //         } catch (\Throwable $e) {
    //             \Log::error("Failed to send order success email for order ID {$order->id}: " . $e->getMessage());
    //         }

    //         return redirect()->route('encorecustom_com')->with('success', 'Order created successfully!');
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', $th->getMessage());
    //     }
    // }

    // API endpoints
    public function getCustomers(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $search = $request->get('search', '');
                $query = \App\Models\User::whereHas('roles', function ($role) {
                    $role->where('name', '=', 'customer');
                });

                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                }

                $customers = $query->select('id', 'name', 'email')
                    // ->limit(50)
                    ->get()
                    ->map(function ($customer) {
                        $text = ($customer->name ?? '') . ' (' . ($customer->email ?? '') . ')';
                        return [
                            'id' => $customer->id,
                            'text' => $text
                        ];
                    });

                return response()->json(['results' => $customers]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function checkCustomerDetails($id)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $customerDetail = CustomerFacade::getCustomerByUserId($id);
                if (!$customerDetail) {
                    return response()->json([
                        'completed' => false,
                        'message' => 'Customer details record does not exist.'
                    ]);
                }

                $requiredFields = ['country_id', 'country', 'address', 'city', 'postal_code'];
                $missingFields = [];
                foreach ($requiredFields as $field) {
                    if (is_null($customerDetail->$field) || trim($customerDetail->$field) === '') {
                        $missingFields[] = $field;
                    }
                }

                if (!empty($missingFields)) {
                    return response()->json([
                        'completed' => false,
                        'message' => 'Customer details are incomplete.',
                        'missing_fields' => $missingFields
                    ]);
                }

                $salesTax = PaymentFacade::getSalesTax($customerDetail);
                $salesTaxRate = (isset($salesTax['success']) && $salesTax['success'])
                    ? (float) ($salesTax['tax_rate'] ?? 0)
                    : 0;

                return response()->json([
                    'completed' => true,
                    'sales_tax_rate' => $salesTaxRate,
                ]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function getShippingMethods(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $search = $request->get('search', '');
                $query = ShippingMethod::where('is_active', 1);

                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }

                $shippingMethods = $query->select('id', 'name', 'description')
                    // ->limit(50)
                    ->get()
                    ->map(function ($method) {
                        $text = $method->name ?? 'N/A';
                        if ($method->description) {
                            $text .= ' - ' . $method->description;
                        }
                        return [
                            'id' => $method->id,
                            'text' => $text
                        ];
                    });

                return response()->json(['results' => $shippingMethods]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function getPaymentMethods(Request $request)
    {
        if (auth()->user()->can('manage orders')) {
            try {
                $search = $request->get('search', '');
                $query = PaymentMethod::where('is_active', 1);

                if ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }

                $paymentMethods = $query->select('id', 'name', 'description')
                    // ->limit(50)
                    ->get()
                    ->map(function ($method) {
                        $text = $method->name ?? 'N/A';
                        if ($method->description) {
                            $text .= ' - ' . $method->description;
                        }
                        return [
                            'id' => $method->id,
                            'text' => $text
                        ];
                    });

                return response()->json(['results' => $paymentMethods]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    // API endpoints for Select2 dropdowns
    public function getProducts(Request $request)
    {
        try {
            $products = OrderFacade::getProduct($this->shopSalesChannelId, $request);

            return response()->json(['results' => $products]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function getSubProducts(Request $request)
    {
            try {
                
                $subProducts = OrderFacade::getSubProducts($this->shopSalesChannelId, $request);

                return response()->json(['results' => $subProducts]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
    }

    public function getSizes(Request $request, $subProductId)
    {
        try {
            $sizes = OrderFacade::getSizes($subProductId, $request, $this->shopSalesChannelId);

            return response()->json(['results' => $sizes]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function getColors(Request $request, $subProductId, $sizeId)
    {
        try {
            $colors = OrderFacade::getColors($subProductId, $sizeId, $request, $this->shopSalesChannelId);

            return response()->json(['results' => $colors]);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    public function getAvailableQty($subProductId, $sizeId, $colorId)
    {
        try {
            $availableQty = OrderFacade::getAvailableQty($subProductId, $sizeId, $colorId, $this->shopSalesChannelId);
            return response()->json(['available_qty' => $availableQty]);
        } catch (\Throwable $th) {
            return response()->json(['available_qty' => 0]);
        }
    }

    public function getUnitPrice($subProductId)
    {
        try {
            $subProductPrice = OrderFacade::getUnitPrice($subProductId);
            return response()->json(['unit_price' => $subProductPrice]);

        } catch (\Throwable $th) {
            return response()->json(['unit_price' => 0.00]);
        }
    }

    public function calculateOrderFees(Request $request)
    {
        try {
            $fees = OrderFacade::calculateOrderFees($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $fees,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function fullfillOrder($orderId)
    {
        try {
            $fullfillOrder = OrderFacade::fullfillOrder($orderId);

            try {
                app_Notify()->sendNotification('key_order_fulfilled', [
                    '{order_no}'     => str_pad((string) $orderId, 4, '0', STR_PAD_LEFT),
                    '{fulfilled_by}' => auth()->user()->name ?? 'Staff',
                ], [
                    'order_id'      => (int) $orderId,
                    'actor_user_id' => auth()->id(),
                    'category'      => 'order',
                    'action_url'    => route('orders'),
                ]);
            } catch (\Throwable $e) {
                \Log::error("Failed to send order fulfilled notification for order ID {$orderId}: " . $e->getMessage());
            }

            return response()->json(['status' => 'success', 'message' => 'Order fullfilled successfully']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }
}
