<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\TempOrderBillingDetail;
use App\Traits\OrderHelper;
use domain\Facades\InventoryFacade\InventoryNoteFacade;
use domain\Facades\OrderFacade\OrderFacade;
use domain\Facades\PaymentFacade\PaymentFacade;
use domain\Facades\ProductMasterFacade\ProductMasterFacade;
use domain\Facades\ShippingFacade\USPShippingFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApiController extends Controller
{
    use OrderHelper;

    public function storeOrder(Request $request)
    {
        try {
            $request->merge(['inventory_type_id' => $request->header('inventory-type-id') ?? null ]);
            $request->merge(['sales_channel_id' => $request->header('sales-channel-id') ?? null ]);
            $request->merge(['inventory_transaction_id' => InventoryNoteFacade::getTransactionTypeId('online_purchase')]);
            $request->merge(['fulfillment_status' => 0]);
            $request->merge(['shipping_method_id' => 2]);
            $request->merge(['payment_method_id' => 2]);
            $request->merge(['user_id' => auth()->user()->id]);


            // check card availability
            $payment = PaymentFacade::checkCardAvailability($request->all());
            if($payment['status'] == 'error'){
                return response()->json([
                    'success' => false,
                    'message' => $payment['message'],
                ]);
            }
            DB::beginTransaction();

            // store order
            $order = OrderFacade::storeOnlineOrder($request->all());

            // proceed online payment
            $payment = PaymentFacade::proceedOnlinePayment($request->all(), $order);
            if($payment['status'] == 'error'){
                return response()->json([
                    'success' => false,
                    'message' => $payment['message'],
                ]);
            }

            DB::commit();

            // Send order confirmation & receipt email to the customer and passive template users
            try {
                email_Notify()->sendEmailFromTemplate('key_order_confirmation_customer', [
                    'orderId' => $order->id,
                ]);
            } catch (\Throwable $e) {
                \Log::error("Failed to send order success email for order ID {$order->id}: " . $e->getMessage());
            }

            // Send in-app notification for new online order
            try {
                app_Notify()->sendNotification('key_new_online_order', [
                    '{order_no}'      => str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                    '{customer_name}' => auth()->user()->name ?? 'Customer',
                    '{order_total}'   => number_format((float) ($order->invoice_total ?? $order->sub_total ?? 0), 2),
                    '{items_count}'   => (string) ($order->items_count ?? 0),
                ], [
                    'order_id'          => $order->id,
                    'inventory_type_id' => $order->inventory_type_id,
                    'category'          => 'order',
                    'action_url'        => route('orders'),
                ]);
            } catch (\Throwable $e) {
                \Log::error("Failed to send new online order notification for order ID {$order->id}: " . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully!'
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function getCustomerOrderById($id)
    {
        try {
            $order = OrderFacade::getCustomerOrderById($id);
            $inventoryTypeId = $order->inventory_type_id;
            $order->orderItems->each(function($orderItem) use($inventoryTypeId){
                ProductMasterFacade::bindProductDisplayDetails([$orderItem->subProductDetail], $inventoryTypeId);
            });
            return response()->json([
                'success' => true,
                'data' => $order
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function getOrderReceiptDetails($id)
    {
        try {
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
                return response()->json(['success' => false, 'message' => 'Order not found.']);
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
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ]);
        }
    }
}
