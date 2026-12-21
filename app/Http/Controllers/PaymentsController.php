<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderPaymentDetail;
use App\Models\OrderReturnTransaction;
use App\Models\Order;
use Carbon\Carbon;
use App\Traits\OrderHelper;

use App\Models\QuickbookRecord;
use App\Models\QuickbooksToken;

class PaymentsController extends Controller
{
    use OrderHelper;

    public function payments(){
        if (auth()->user()->can('manage payments')) {
            $paymentMethods = OrderPaymentDetail::select('transaction_account_type')
                ->distinct()
                ->whereNotNull('transaction_account_type')
                ->orderBy('transaction_account_type')
                ->pluck('transaction_account_type');
            return view('pages.payments.index', compact('paymentMethods'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getPayments(Request $request)
    {
        if (!auth()->user()->can('manage payments')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $query = OrderPaymentDetail::with(['order.salesChannel', 'orderReturn']);

        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->has('status') && $request->status !== 'all' && $request->status !== '') {
            if ((string) $request->status === (string) OrderPaymentDetail::STATUS_REFUNDED || $request->status === 'refunded') {
                $query->where(function ($q) {
                    $q->where('is_refund', 1)
                      ->orWhere('payment_status', OrderPaymentDetail::STATUS_REFUNDED);
                });
            } else {
                $statusVal = (int) $request->status;
                $query->where('is_refund', 0)
                    ->where(function ($q) use ($statusVal) {
                        $q->where('payment_status', $statusVal)
                          ->orWhereHas('order', function ($oq) use ($statusVal) {
                              $oq->where('payment_status', $statusVal);
                          });
                    });
            }
        }

        if ($request->has('payment_method') && $request->payment_method != 'all') {
            $query->where('transaction_account_type', $request->payment_method);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = trim((string) $request->search);
            $numericSearch = ltrim(preg_replace('/\D/', '', $search), '0');

            $query->where(function ($q) use ($search, $numericSearch) {
                $q->where('order_id', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_account_type', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_id', 'LIKE', "%{$search}%")
                  ->orWhere('sub_total', 'LIKE', "%{$search}%")
                  ->orWhere('invoice_total', 'LIKE', "%{$search}%")
                  ->orWhere('paid_amount', 'LIKE', "%{$search}%")
                  ->orWhereHas('orderReturn', function ($rq) use ($search) {
                      $rq->where('return_no', 'LIKE', "%{$search}%");
                  });

                if ($numericSearch !== '') {
                    $q->orWhere('order_id', (int) $numericSearch);
                }
            });
        }

        $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        $payments = $query->paginate(10);

        $data = [];
        foreach ($payments as $payment) {
            $order = $payment->order;
            $orderReturn = $payment->orderReturn;
            $isRefund = ((int) ($payment->is_refund ?? 0) === 1)
                || ((int) ($payment->payment_status ?? 0) === OrderPaymentDetail::STATUS_REFUNDED);

            // Map status (Paid / Pending / Failed / Refunded)
            if ($isRefund) {
                $isExchangeRefund = $orderReturn && $orderReturn->return_type === 'exchange';
                $status_name = $isExchangeRefund ? 'Exchange Refund' : 'Refunded';
                $status_class = 'refunded_card';
            } else {
                $status_name = 'Pending';
                $status_class = 'pending_card';

                $effectiveStatus = $order ? (int) $order->payment_status : (int) ($payment->payment_status ?? 0);
                if ($effectiveStatus === OrderPaymentDetail::STATUS_PAID) {
                    $status_name = 'Paid';
                    $status_class = 'withdrawn_card';
                } elseif ($effectiveStatus === OrderPaymentDetail::STATUS_FAILED) {
                    $status_name = 'Failed';
                    $status_class = 'pending_card';
                }
            }

            $payment_method_val = $payment->transaction_account_type ?: 'Unknown';
            $payment_method_img = '';

            if (stripos($payment_method_val, 'visa') !== false || $payment->card_type_id == 1) {
                $payment_method_img = '<img src="' . asset('assets/payments/visa_card.png') . '" alt="Visa" style="width: 18px; margin-right:5px;"> Visa';
            } elseif (stripos($payment_method_val, 'master') !== false || $payment->card_type_id == 2) {
                $payment_method_img = '<img src="' . asset('assets/payments/master_card.png') . '" alt="Mastercard" style="width: 18px; margin-right:5px;"> Mastercard';
            } elseif (stripos($payment_method_val, 'american_express') !== false || stripos($payment_method_val, 'american') !== false || stripos($payment_method_val, 'amex') !== false || $payment->card_type_id == 3) {
                $payment_method_img = '<img src="' . asset('assets/payments/american_express.png') . '" alt="American Express" style="width: 18px; margin-right:5px;"> American Express';
            } else {
                if ($payment->payment_method_id == 1) {
                    $payment_method_val = 'Cash';
                } elseif ($payment->payment_method_id == 2 && strtolower($payment_method_val) === 'unknown') {
                    $payment_method_val = 'Card';
                }
                $payment_method_img = htmlspecialchars($payment_method_val);
            }

            $date = $payment->created_at ? Carbon::parse($payment->created_at)->format('d M, Y') : '-';
            $isMerged = (int) ($payment->is_merged_qb ?? 0) === 1;
            $amountPrefix = $isRefund ? '-$' : '$';

            $data[] = [
                'id' => $payment->id,
                'is_refund' => $isRefund,
                'is_merged_qb' => $isMerged,
                'date' => $date,
                'status_html' => '<span class="' . $status_class . '">' . $status_name . '</span>',
                'order_id' => $payment->order_id,
                'order_number' => '#' . $this->order_number($payment->order_id),
                'return_no' => $orderReturn ? $orderReturn->return_no : null,
                'return_url' => $payment->order_return_id ? route('admin.returns.show', $payment->order_return_id) : null,
                'sales_channel' => $order->salesChannel->name ?? ($orderReturn ? strtoupper((string) $orderReturn->channel) : 'N/A'),
                'payment_method' => $payment_method_img,
                'sub_total' => $amountPrefix . number_format((float) $payment->sub_total, 2),
                'shipping_fee' => '$' . number_format((float) $payment->shipping_fee, 2),
                'tax' => $amountPrefix . number_format((float) $payment->sales_tax, 2),
                'invoice_total' => $amountPrefix . number_format((float) $payment->invoice_total, 2),
                'processing_fee' => '$' . number_format((float) $payment->processing_fee, 2),
                'paid_amount' => $amountPrefix . number_format((float) $payment->paid_amount, 2),
            ];
        }

        return response()->json([
            'data' => $data,
            'current_page' => $payments->currentPage(),
            'last_page' => $payments->lastPage(),
            'total' => $payments->total(),
        ]);
    }

    public function mergeToQuickBooks(Request $request)
    {
        if (!auth()->user()->can('manage payments')) {
            return response()->json(['success' => false, 'message' => 'Permission Error!'], 403);
        }

        $paymentIds = $request->input('payment_ids', []);
        if (empty($paymentIds) || !is_array($paymentIds)) {
            return response()->json(['success' => false, 'message' => 'No payments selected.'], 400);
        }

        $payments = OrderPaymentDetail::with(['order.orderBillingDetail', 'order.orderItems'])
            ->whereIn('id', $paymentIds)
            ->get();

        if ($payments->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Selected payments not found.'], 404);
        }

        $mergedIds = [];

        foreach ($payments as $payment) {
            $order = $payment->order;
            $orderId = $payment->order_id ?: ($order ? $order->id : 0);
            $paymentType = $payment->transaction_account_type ?: 'Card';
            $isRefund = (int) ($payment->is_refund ?? 0) === 1 ? 1 : 0;
            $amount = (float) ($payment->paid_amount ?: $payment->invoice_total ?: 0);
            $billing = $order ? $order->orderBillingDetail : null;

            $existing = QuickbookRecord::where('record_id', $payment->id)
                ->where('is_refund', $isRefund)
                ->first();

            if ($existing && (int) $existing->export_status === 1) {
                $mergedIds[] = $payment->id;
                continue;
            }

            $docPrefix = $isRefund === 1 ? 'RR-' : 'SR-';
            $qbDocNumber = $docPrefix . ($order ? ($order->order_no ?: $order->id) : $payment->id);
            $qbReceiptId = 'QB-' . ($isRefund === 1 ? 'RR-' : '') . time() . '-' . $payment->id;

            QuickbookRecord::updateOrCreate(
                [
                    'record_id' => $payment->id,
                    'order_id' => $orderId,
                    'payment_type' => $paymentType,
                    'is_refund' => $isRefund,
                    'from_tsr_module' => 0,
                ],
                [
                    'transaction_created_at' => $payment->created_at,
                    'amount' => $amount,
                    'receipt_date' => $payment->created_at ? Carbon::parse($payment->created_at)->toDateString() : now()->toDateString(),
                    'reference_no' => $payment->transaction_id,
                    'email' => $billing ? $billing->email : null,
                    'billing_address' => $billing ? trim(($billing->address ?? '') . ' ' . ($billing->city ?? '')) : null,
                    'shipping_address' => $billing ? trim(($billing->shipping_address ?? '') . ' ' . ($billing->shipping_city ?? '')) : null,
                    'export_status' => 1,
                    'sales_receipt_id' => $qbReceiptId,
                    'qb_doc_number' => $qbDocNumber,
                    'qb_raw_response' => json_encode([
                        'status' => 'merged',
                        'receipt_type' => $isRefund === 1 ? 'RefundReceipt' : 'SalesReceipt',
                        'merged_at' => now()->toDateTimeString(),
                        'payment_id' => $payment->id,
                        'order_id' => $orderId,
                        'amount' => $amount,
                    ]),
                ]
            );

            $payment->update(['is_merged_qb' => 1]);
            if ($payment->order_return_transaction_id) {
                OrderReturnTransaction::where('id', $payment->order_return_transaction_id)
                    ->update(['is_merged_qb' => true]);
            }

            $mergedIds[] = $payment->id;
        }

        return response()->json([
            'success' => true,
            'message' => count($mergedIds) . ' record(s) merged with QuickBooks successfully.',
            'merged_ids' => $mergedIds,
        ]);
    }
}
