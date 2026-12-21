<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderPaymentDetail;
use App\Models\Order;
use App\Models\ShippingMethod;
use Carbon\Carbon;
use App\Traits\OrderHelper;
use Maatwebsite\Excel\Facades\Excel;

class PaymentReportController extends Controller
{
    use OrderHelper;

    public function payment_report(){
        if (auth()->user()->can('manage payment reports')) {
            $paymentMethods = OrderPaymentDetail::select('transaction_account_type')
                ->distinct()
                ->whereNotNull('transaction_account_type')
                ->pluck('transaction_account_type');

            $deliveryMethods = ShippingMethod::all();
            
            return view('pages.payment_report.index', compact('paymentMethods', 'deliveryMethods'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getPaymentReports(Request $request)
    {
        if (!auth()->user()->can('manage payment reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $baseQuery = OrderPaymentDetail::with(['order.shippingMethodDetail'])->where('is_refund', 0);

        if ($request->has('payment_status') && $request->payment_status != 'all') {
            $baseQuery->whereHas('order', function ($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        if ($request->has('payment_method') && $request->payment_method != 'all') {
            $baseQuery->where('transaction_account_type', $request->payment_method);
        }

        if ($request->has('delivery_method') && $request->delivery_method != 'all') {
            $baseQuery->whereHas('order', function ($q) use ($request) {
                $q->where('shipping_method_id', $request->delivery_method);
            });
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $baseQuery->where(function($q) use ($search) {
                $q->where('order_id', 'LIKE', "%{$search}%")
                  ->orWhere('transaction_account_type', 'LIKE', "%{$search}%")
                  ->orWhere('sub_total', 'LIKE', "%{$search}%")
                  ->orWhere('invoice_total', 'LIKE', "%{$search}%");
            });
        }

        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfYear = $now->copy()->startOfYear();
        $endOfYear = $now->copy()->endOfYear();

        $monthQuery = clone $baseQuery;
        $monthQuery->whereBetween('created_at', [$startOfMonth, $endOfMonth]);

        $yearQuery = clone $baseQuery;
        $yearQuery->whereBetween('created_at', [$startOfYear, $endOfYear]);

        $netInvoiceExpr = "GREATEST(0, order_payment_details.invoice_total - COALESCE((SELECT returned_total FROM orders WHERE orders.id = order_payment_details.order_id), 0) + COALESCE((SELECT exchange_total FROM orders WHERE orders.id = order_payment_details.order_id), 0))";

        // Cards data based on this month (net after returns/exchanges)
        $clonedQueryM = clone $monthQuery;
        $totalSumMonth = (float) ($clonedQueryM->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);
        
        $clonedQueryComM = clone $monthQuery;
        $completeSumMonth = (float) ($clonedQueryComM->whereHas('order', function($q) { $q->where('payment_status', 1); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        $clonedQueryPenM = clone $monthQuery;
        $pendingSumMonth = (float) ($clonedQueryPenM->whereHas('order', function($q) { $q->where('payment_status', 0); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        $clonedQueryCanM = clone $monthQuery;
        $cancelSumMonth = (float) ($clonedQueryCanM->whereHas('order', function($q) { $q->where('payment_status', 2); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        // Cards data based on this year (net after returns/exchanges)
        $clonedQueryY = clone $yearQuery;
        $totalSumYear = (float) ($clonedQueryY->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);
        
        $clonedQueryComY = clone $yearQuery;
        $completeSumYear = (float) ($clonedQueryComY->whereHas('order', function($q) { $q->where('payment_status', 1); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        $clonedQueryPenY = clone $yearQuery;
        $pendingSumYear = (float) ($clonedQueryPenY->whereHas('order', function($q) { $q->where('payment_status', 0); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        $clonedQueryCanY = clone $yearQuery;
        $cancelSumYear = (float) ($clonedQueryCanY->whereHas('order', function($q) { $q->where('payment_status', 2); })->selectRaw("SUM({$netInvoiceExpr}) as net_sum")->value('net_sum') ?? 0);

        // Main table query
        $query = clone $baseQuery;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if (!empty($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $query->orderBy('created_at', 'desc');

        $payments = $query->paginate(10);
        
        $data = [];
        foreach($payments as $payment) {
            $order = $payment->order;
            
            // Map payment_status
            $status_name = 'Pending';
            $status_class = 'pending_card';
            
            if($order) {
                if ($order->payment_status == 1) {
                    $status_name = 'Paid';
                    $status_class = 'paid_card'; // using paid_card for complete
                } elseif ($order->payment_status == 2) {
                    $status_name = 'Failed';
                    $status_class = 'unfulfilled_card'; // using unfulfilled_card for failed
                }
            }

            $payment_method_val = $payment->transaction_account_type ?: 'Unknown';
            $payment_method_img = '';
            
            if (stripos($payment_method_val, 'visa') !== false) {
                $payment_method_img = '<img src="'.asset('assets/payments/visa_card.png').'" alt="Visa" style="width: 18px; margin-right:5px;"> Visa';
            } elseif (stripos($payment_method_val, 'master') !== false) {
                $payment_method_img = '<img src="'.asset('assets/payments/master_card.png').'" alt="Mastercard" style="width: 18px; margin-right:5px;"> Mastercard';
            } elseif (stripos($payment_method_val, 'american_express') !== false) {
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

            $hasReturns = $order && $order->has_returns;
            $invoiceTotalDisplay = $hasReturns
                ? '<strong>$' . number_format((float) $order->net_invoice_total, 2) . '</strong>'
                    . '<br><small class="text-muted">Sale: $' . number_format((float) $payment->invoice_total, 2)
                    . ((float) ($order->refunded_amount ?? 0) > 0 ? ' | <span class="text-danger">Ref: -$' . number_format((float) $order->refunded_amount, 2) . '</span>' : '')
                    . '</small>'
                : '$' . number_format($payment->invoice_total, 2);

            $paidAmountDisplay = $hasReturns
                ? '<strong>$' . number_format((float) $order->net_paid_amount, 2) . '</strong>'
                    . '<br><small class="text-muted">Orig: $' . number_format((float) $payment->paid_amount, 2) . '</small>'
                : '$' . number_format($payment->paid_amount, 2);

            $data[] = [
                'date' => $date,
                'status_html' => '<span class="'. $status_class .'">' . $status_name . '</span>',
                'order_id' => $payment->order_id,
                'order_number' => '#' . $this->order_number($payment->order_id),
                'sales_channel' => $payment->order->salesChannel->name ?? 'N/A',
                'payment_method' => $payment_method_img,
                'sub_total' => '$' . number_format($payment->sub_total, 2),
                'shipping_fee_rate' => $payment->shipping_fee_rate.'%',
                'shipping_fee' => '$' . number_format($payment->shipping_fee, 2),
                'sales_tax_rate' => $payment->sales_tax_rate.'%',
                'tax' => '$' . number_format($payment->sales_tax, 2),
                'invoice_total' => $invoiceTotalDisplay,
                'processing_fee' => '$' . number_format($payment->processing_fee, 2),
                'paid_amount' => $paidAmountDisplay,
            ];
        }

        return response()->json([
            'data' => $data,
            'current_page' => $payments->currentPage(),
            'last_page' => $payments->lastPage(),
            'total' => $payments->total(),
            'cards' => [
                'total_sum_month' => number_format($totalSumMonth, 2),
                'complete_sum_month' => number_format($completeSumMonth, 2),
                'pending_sum_month' => number_format($pendingSumMonth, 2),
                'cancel_sum_month' => number_format($cancelSumMonth, 2),
                'total_sum_year' => number_format($totalSumYear, 2),
                'complete_sum_year' => number_format($completeSumYear, 2),
                'pending_sum_year' => number_format($pendingSumYear, 2),
                'cancel_sum_year' => number_format($cancelSumYear, 2),
            ]
        ]);
    }

    public function export(Request $request)
    {
        if (!auth()->user()->can('manage payment reports')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $paymentStatus = $request->input('payment_status');
        $paymentMethod = $request->input('payment_method');
        $deliveryMethod = $request->input('delivery_method');
        $search = $request->input('search');

        $filename = 'payment_report';
        if ($startDate && $endDate) {
            $startFormatted = Carbon::parse($startDate)->format('Y-m-d');
            $endFormatted = Carbon::parse($endDate)->format('Y-m-d');
            $filename .= '_' . $startFormatted . '_to_' . $endFormatted;
        }
        $filename .= '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new \App\Exports\PaymentReportExport(
                $startDate,
                $endDate,
                $paymentStatus,
                $paymentMethod,
                $deliveryMethod,
                $search
            ),
            $filename
        );
    }
}
