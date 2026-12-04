<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\CustomerDetail;
use App\Models\User;
use App\Traits\OrderHelper;
use Carbon\Carbon;
use domain\Facades\OrderFacade\OrderFacade;
use domain\Facades\ProductMasterFacade\ProductMasterFacade;
use domain\Facades\UserFacade\CustomerFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileApiController extends Controller
{

    use OrderHelper;

    public function get_countries()
    {
        try {
            $countries = Country::where('is_active', 1)->orderBy('name')->get();

            return response()->json([
                'success'          => true,
                'data'             => $countries,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }

    }

    public function get_customer_details()
    {
        try {
            $customerDetail = CustomerFacade::getCustomerByUserId(auth()->user()->id);

            return response()->json([
                'success'          => true,
                'data'             => $customerDetail,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function profile_view()
    {
        $user = auth()->user();

        // Ensure customer details record exists
        $customerDetail = $user->customerDetail;
        if (!$customerDetail) {
            $customerDetail = CustomerDetail::create([
                'user_id' => $user->id,
                'first_name' => explode(' ', $user->name)[0] ?? 'User',
                'last_name' => explode(' ', $user->name)[1] ?? '',
                'preferred_language' => 'English (US)'
            ]);
        }

        $countries = Country::where('is_active', 1)->orderBy('name')->get();

        return view('pages.customer_end.profile.index', compact('user', 'customerDetail', 'countries'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $customerDetail = $user->customerDetail;
        if (!$customerDetail) {
            $customerDetail = CustomerDetail::create([
                'user_id' => $user->id,
                'first_name' => explode(' ', $user->name)[0] ?? 'User',
                'last_name' => explode(' ', $user->name)[1] ?? '',
                'preferred_language' => 'English (US)'
            ]);
        }

        $section = $request->input('section');

        if ($section === 'name') {
            $customerDetail->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name ?? '',
            ]);

            $user->update([
                'name' => trim($request->first_name . ' ' . ($request->last_name ?? '')),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Name updated successfully!',
                'data' => [
                    'full_name' => $user->name,
                    'first_name' => $customerDetail->first_name,
                ]
            ]);
        }

        if ($section === 'dob') {
            $customerDetail->update([
                'date_of_birth' => $request->date_of_birth,
            ]);

            $dob = Carbon::parse($request->date_of_birth);
            $age = $dob->age;

            return response()->json([
                'success' => true,
                'message' => 'Date of birth updated successfully!',
                'data' => [
                    'dob_formatted' => $dob->format('F d, Y'),
                    'age' => $age,
                ]
            ]);
        }

        if ($section === 'country') {
            $country = Country::find($request->country_id);
            $customerDetail->update([
                'country_id' => $country->id,
                'country' => $country->name,
                'country_code' => $country->code,
                'dial_code' => $country->dial_code,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Country/Region updated successfully!',
                'data' => [
                    'country_name' => $country->name,
                    'country_flag' => $country->flag,
                ]
            ]);
        }

        if ($section === 'language') {
            $customerDetail->update([
                'preferred_language' => $request->preferred_language,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Preferred language updated successfully!',
                'data' => [
                    'language' => $request->preferred_language,
                ]
            ]);
        }

        if ($section === 'contact') {
            if($request->email && $request->email != $user->email && $user->is_social = 1){
                return response()->json(['success' => false, 'message' => 'Cannot change your Email.']);
            }
            $user->update([
                'email' => $request->email,
            ]);

            $customerDetail->update([
                'phone_number' => $request->phone_number,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contact details updated successfully!',
                'data' => [
                    'email' => $request->email,
                    'phone_number' => $request->phone_number,
                ]
            ]);
        }

        if ($section === 'avatar') {
            if ($request->hasFile('profile_pic')) {
                // Delete old profile pic
                if (!empty($user->profile_pic)) {
                    $oldPath = str_replace('storage/', '', $user->profile_pic);
                    if (Storage::disk('public')->exists($oldPath)) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $file = $request->file('profile_pic');
                $path = Storage::disk('public')->putFile('profile_pics', $file);

                $user->update([
                    'profile_pic' => 'public/storage/' . $path,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Profile picture updated successfully!',
                    'data' => [
                        'profile_pic_url' => $user->profile_pic_url,
                    ]
                ]);
            }
        }

        if ($section === 'address') {
            $customerDetail->update([
                'address' => $request->address,
                'street' => $request->street,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'phone_number' => $request->phone_number,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Billing address updated successfully!',
                'data' => [
                    'address' => $request->address,
                    'street' => $request->street,
                    'city' => $request->city,
                    'state' => $request->state,
                    'postal_code' => $request->postal_code,
                    'phone_number' => $request->phone_number,
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid section updated.']);
    }

    public function order_summary()
    {
        try {
            $user = auth()->user();
            $customerDetail = $user->customerDetail;

            $orders = $user->orderDetails()->get();

            $totalOrders = $orders->count();
            $inPacking = $orders->where('fulfillment_status', 0)->count();
            $delivered = $orders->where('fulfillment_status', 1)->count();
            $refundAndCancel = $orders->where('payment_status', 3)->count();

            $data = [
                'user' => $user,
                'customerDetail' => $customerDetail,
                'totalOrders' => $totalOrders,
                'inPacking' => $inPacking,
                'delivered' => $delivered,
                'refundAndCancel' => $refundAndCancel,
            ];

        return response()->json([
                'success'          => true,
                'data'             => $data,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function order_history(Request $request)
    {
        try {
            $user = auth()->user();
            $inventoryTypeId = $this->resolveInventoryTypeId($request);

            $orderQry = $user->orderDetails()
                ->with(['orderItems.subProduct', 'paymentMethodDetail', 'orderItems.sizeDetail', 'shippingMethodDetail']);

            $orders = $orderQry->orderBy('created_at', 'desc')->get();

            $orders->each(function($order) use($inventoryTypeId){
                $order->orderItems->each(function($orderItem) use($inventoryTypeId){
                    ProductMasterFacade::bindProductDisplayDetails([$orderItem->subProduct], $inventoryTypeId);
                });
            });

            return response()->json([
                'success'          => true,
                'data'             => $orders,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function getOrderById($id)
    {
        $order = OrderFacade::getCustomerOrderById($id);
        $odHelper = $this;
        return view('pages.customer_end.profile.partials.order_details_modal_body', compact('order', 'odHelper'));
    }

    public function getReceiptDetails($id)
    {
        $order = \App\Models\Order::with([
            'orderItems.subProductDetail',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'paymentMethodDetail',
            'customerDetails',
            'userDetails'
        ])
        ->where('user_id', auth()->id())
        ->where('id', $id)
        ->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        // Format names
        $customerName = trim(($order->customerDetails->first_name ?? '') . ' ' . ($order->customerDetails->last_name ?? ''));
        if (empty($customerName)) {
            $customerName = $order->userDetails->name ?? 'Customer';
        }

        // Payment method
        $paymentMethod = $order->paymentMethodDetail->name ?? $order->payment_method ?? 'Card';
        if (stripos($paymentMethod, 'cash') !== false) {
            $paymentMethod = 'Cash';
        } else {
            $paymentMethod = 'Card';
        }

        // Format Date
        $dateFormatted = $order->created_at ? $order->created_at->format('m-d-Y') : date('m-d-Y');

        // Transaction ID
        $paymentDetail = \App\Models\OrderPaymentDetail::where('order_id', $order->id)->first();
        $transactionId = $paymentDetail->transaction_id ?? null;
        if (!$transactionId) {
            // Fallback: Generate a formatted mock transaction ID using date and order number if no transaction_id exists in db
            $transactionId = '12' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . str_pad(hexdec(substr(md5($order->id), 0, 4)), 6, '0', STR_PAD_LEFT);
        }

        // Subtotal, tax, shipping fee, other fee (artwork), discount
        $subtotal = (double) $order->sub_total;
        $tax = (double) $order->sales_tax;
        $shipping = (double) $order->shipping_fee;
        $otherFees = (double) $order->other_fee;
        $discount = (double) $order->discount_amount;
        $amountToPay = (double) $order->invoice_total;

        // Paid amount
        $paidAmount = (double) $order->paid_amount;
        if ($paidAmount <= 0 && $order->payment_status == 1) {
            $paidAmount = $amountToPay;
        }

        // Card processing fee
        $processingFee = (double) $order->processing_fee;
        if ($processingFee <= 0 && $paymentMethod === 'Card') {
            $processingFee = round($amountToPay * 0.03, 2);
        }

        // Total Paid
        $totalPaid = $paidAmount + $processingFee;

        // Balance to pay
        // $balanceToPay = (double) $order->balance_invoice;
        // if ($balanceToPay <= 0 && $order->payment_status == 1) {
        //     $balanceToPay = 0.00;
        // }

        return response()->json([
            'success' => true,
            'data' => [
                'order_number' => $this->order_number($order->id),
                'customer_name' => $customerName,
                'payment_method' => $paymentMethod,
                'date' => $dateFormatted,
                'transaction_id' => $transactionId,
                'subtotal' => number_format($subtotal, 2),
                'tax' => number_format($tax, 2),
                'shipping' => number_format($shipping, 2),
                'other_fees' => number_format($otherFees, 2),
                'discount' => number_format($discount, 2),
                'amount_to_pay' => number_format($amountToPay, 2),
                'paid_amount' => number_format($paidAmount, 2),
                'processing_fee' => number_format($processingFee, 2),
                'total_paid' => number_format($totalPaid, 2),
            ]
        ]);
    }


    public function getOrderPaymentDetails()
    {
        try {
            $user = auth()->user();

            $orders = $user->orderDetails()
                ->with(['paymentMethodDetail'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success'          => true,
                'data'             => $orders,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }

    }

    public function gift_cards()
    {
        $user = auth()->user();
        $customerDetail = $user->customerDetail;
        return view('pages.customer_end.profile.gift_cards', compact('user', 'customerDetail'));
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

