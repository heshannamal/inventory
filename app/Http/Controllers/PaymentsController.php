<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderPaymentDetail;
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

        $query = OrderPaymentDetail::with('order');

        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('payment_status', $request->status);
            });
        }

        if ($request->has('payment_method') && $request->payment_method != 'all') {
            $query->where('transaction_account_type', $request->payment_method);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_id', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_account_type', 'LIKE', "%{$search}%")
                  ->orWhere('sub_total', 'LIKE', "%{$search}%")
                  ->orWhere('invoice_total', 'LIKE', "%{$search}%");
            });
        }

        $query->orderBy('created_at', 'desc');
        
        $payments = $query->paginate(10);

        $paymentIds = $payments->pluck('id')->toArray();
        $orderIds = $payments->pluck('order_id')->filter()->toArray();

        $mergedRecords = QuickbookRecord::where('export_status', 1)
            ->where(function($q) use ($paymentIds, $orderIds) {
                $q->whereIn('record_id', $paymentIds);
                if (!empty($orderIds)) {
                    $q->orWhereIn('order_id', $orderIds);
                }
            })
            ->get();

        $mergedPaymentIdMap = $mergedRecords->pluck('record_id')->filter()->flip()->toArray();
        $mergedOrderIdMap = $mergedRecords->pluck('order_id')->filter()->flip()->toArray();
        
        $data = [];
        foreach($payments as $payment) {
            $order = $payment->order;
            
            // Map payment_status
            $status_name = 'Pending';
            $status_class = 'pending_card';
            
            if($order) {
                if ($order->payment_status == 1) {
                    $status_name = 'Paid';
                    $status_class = 'withdrawn_card'; // Paid / Withdrawn colored styling
                } elseif ($order->payment_status == 2) {
                    $status_name = 'Failed';
                    $status_class = 'pending_card';
                }
            }

            $payment_method_val = $payment->transaction_account_type ?: 'Unknown';
            $payment_method_img = '';
            
            if (stripos($payment_method_val, 'visa') !== false || $payment->card_type_id == 1) {
                $payment_method_img = '<img src="'.asset('assets/payments/visa_card.png').'" alt="Visa" style="width: 18px; margin-right:5px;"> Visa';
            } elseif (stripos($payment_method_val, 'master') !== false || $payment->card_type_id == 2) {
                $payment_method_img = '<img src="'.asset('assets/payments/master_card.png').'" alt="Mastercard" style="width: 18px; margin-right:5px;"> Mastercard';
            } elseif (stripos($payment_method_val, 'american_express') !== false || $payment->card_type_id == 3) {
                $payment_method_img = '<img src="'.asset('assets/payments/american_express.png').'" alt="American Express" style="width: 18px; margin-right:5px;"> American Express';
            } else {
                if($payment->payment_method_id == 1){
                    $payment_method_val = "Cash";
                } elseif($payment->payment_method_id == 2){
                    $payment_method_val = "Card";
                } 
                $payment_method_img = htmlspecialchars($payment_method_val);
            }

            $date = Carbon::parse($payment->created_at)->format('d M, Y');
            
            // Format amounts
            $shipping_fee = $order && $order->shipping_fee ? '$' . number_format($order->shipping_fee, 2) : '-';
            $tax = $order && $order->sales_tax ? '$' . number_format($order->sales_tax, 2) : '-';

            // $isMerged = isset($mergedPaymentIdMap[$payment->id]) || ($payment->order_id && isset($mergedOrderIdMap[$payment->order_id]));
            $isMerged = $payment->is_merged_qb == 1;

            $data[] = [
                'id' => $payment->id,
                'is_merged_qb' => $isMerged,
                'date' => $date,
                'status_html' => '<span class="'. $status_class .'">' . $status_name . '</span>',
                'order_id' => $payment->order_id,
                'order_number' => '#' . $this->order_number($payment->order_id),
                'sales_channel' => $payment->order->salesChannel->name ?? 'N/A',
                'payment_method' => $payment_method_img,
                'sub_total' => '$' . number_format($payment->sub_total, 2),
                'shipping_fee' => '$' . number_format($payment->shipping_fee, 2),
                'tax' => '$' . number_format($payment->sales_tax, 2),
                'invoice_total' => '$' . number_format($payment->invoice_total, 2),
                'processing_fee' => '$' . number_format($payment->processing_fee, 2),
                'paid_amount' => '$' . number_format($payment->paid_amount, 2),
            ];
        }

        return response()->json([
            'data' => $data,
            'current_page' => $payments->currentPage(),
            'last_page' => $payments->lastPage(),
            'total' => $payments->total()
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
            $amount = (float) ($payment->paid_amount ?: $payment->invoice_total ?: 0);
            $billing = $order ? $order->orderBillingDetail : null;

            $existing = QuickbookRecord::where('record_id', $payment->id)
                ->orWhere(function ($q) use ($orderId) {
                    if ($orderId > 0) {
                        $q->where('order_id', $orderId)->where('export_status', 1);
                    }
                })
                ->first();

            if ($existing && (int)$existing->export_status === 1) {
                $mergedIds[] = $payment->id;
                continue;
            }

            $qbDocNumber = 'SR-' . ($order ? ($order->order_no ?: $order->id) : $payment->id);
            $qbSalesReceiptId = 'QB-' . time() . '-' . $payment->id;

            QuickbookRecord::updateOrCreate(
                [
                    'record_id' => $payment->id,
                    'order_id' => $orderId,
                    'payment_type' => $paymentType,
                    'is_refund' => 0,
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
                    'sales_receipt_id' => $qbSalesReceiptId,
                    'qb_doc_number' => $qbDocNumber,
                    'qb_raw_response' => json_encode([
                        'status' => 'merged',
                        'merged_at' => now()->toDateTimeString(),
                        'payment_id' => $payment->id,
                        'order_id' => $orderId,
                        'amount' => $amount,
                    ]),
                ]
            );

            $mergedIds[] = $payment->id;
        }

        return response()->json([
            'success' => true,
            'message' => count($mergedIds) . ' payment(s) merged with QuickBooks successfully.',
            'merged_ids' => $mergedIds,
        ]);
    }
}
