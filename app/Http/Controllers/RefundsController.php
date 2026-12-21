<?php

namespace App\Http\Controllers;

use App\Models\OrderReturnTransaction;
use App\Traits\OrderHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RefundsController extends Controller
{
    use OrderHelper;

    public function refunds()
    {
        if (auth()->user()->can('manage payments')) {
            $rawMethods = OrderReturnTransaction::where('direction', 'refund_out')
                ->select('payment_method')
                ->distinct()
                ->whereNotNull('payment_method')
                ->orderBy('payment_method')
                ->pluck('payment_method');

            $refundMethods = $rawMethods->mapWithKeys(function ($method) {
                return [$method => $this->formatRefundMethodLabel((string) $method)];
            });

            return view('pages.refunds.index', compact('refundMethods'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function getRefunds(Request $request)
    {
        if (!auth()->user()->can('manage payments')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $query = OrderReturnTransaction::with([
            'orderReturn',
            'order.salesChannel',
            'order.orderPaymentDetail',
            'processedByUser:id,name',
        ])->where('direction', 'refund_out');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('channel') && $request->channel !== 'all') {
            $channel = $request->channel;
            $query->whereHas('orderReturn', function ($q) use ($channel) {
                $q->where('channel', $channel);
            });
        }

        if ($request->filled('refund_method') && $request->refund_method !== 'all') {
            $query->where('payment_method', $request->refund_method);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $numericSearch = ltrim(preg_replace('/\D/', '', $search), '0');

            $query->where(function ($q) use ($search, $numericSearch) {
                $q->where('order_id', 'LIKE', "%{$search}%")
                    ->orWhere('payment_method', 'LIKE', "%{$search}%")
                    ->orWhere('card_type', 'LIKE', "%{$search}%")
                    ->orWhere('card_last_four', 'LIKE', "%{$search}%")
                    ->orWhere('gateway_transaction_id', 'LIKE', "%{$search}%")
                    ->orWhere('amount', 'LIKE', "%{$search}%")
                    ->orWhereHas('orderReturn', function ($rq) use ($search) {
                        $rq->where('return_no', 'LIKE', "%{$search}%")
                            ->orWhere('return_type', 'LIKE', "%{$search}%");
                    });

                if ($numericSearch !== '') {
                    $q->orWhere('order_id', (int) $numericSearch);
                }
            });
        }

        $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        $refunds = $query->paginate(10);

        $data = [];
        foreach ($refunds as $refund) {
            $orderReturn = $refund->orderReturn;
            $order = $refund->order;

            $isExchange = $orderReturn && $orderReturn->return_type === 'exchange';
            $statusName = $isExchange ? 'Exchange Refund' : 'Refunded';
            $statusClass = $isExchange ? 'pending_card' : 'withdrawn_card';

            $refundMethodHtml = $this->formatRefundMethodHtml($refund, $order);

            $date = $refund->created_at
                ? Carbon::parse($refund->created_at)->format('d M, Y')
                : '-';

            // Compute exact net refunded breakdown matching the actual refund payout
            $refundedAmount = round((float) $refund->amount, 2);
            $subTotal = $refundedAmount;
            $shippingFee = 0.00;
            $tax = 0.00;
            $refundTotal = $refundedAmount;

            if ($orderReturn) {
                $returnedNetSub = round(
                    max(0, (float) $orderReturn->returned_sub_total - (float) $orderReturn->returned_discount),
                    2
                );
                $exchangeNetSub = round(
                    max(0, (float) $orderReturn->exchange_sub_total - (float) $orderReturn->exchange_discount),
                    2
                );

                if ($isExchange) {
                    $subTotal = round(max(0, $returnedNetSub - $exchangeNetSub), 2);
                    $tax = (float) $orderReturn->net_tax_amount < 0
                        ? round(abs((float) $orderReturn->net_tax_amount), 2)
                        : 0.00;
                    $refundTotal = round(abs((float) $orderReturn->net_amount), 2);
                    $shippingFee = 0.00;
                } else {
                    $subTotal = $returnedNetSub;
                    $tax = round((float) $orderReturn->returned_tax, 2);
                    $refundTotal = round((float) $orderReturn->return_credit_total, 2);
                    $shippingFee = round(max(0, $refundTotal - $refundedAmount), 2);
                }
            }

            $salesChannel = $order?->salesChannel?->name
                ?? ($orderReturn ? strtoupper((string) $orderReturn->channel) : 'N/A');

            $data[] = [
                'id' => $refund->id,
                'order_return_id' => $refund->order_return_id,
                'return_no' => $orderReturn?->return_no ?? ('RET-' . $refund->order_return_id),
                'return_url' => $refund->order_return_id ? route('admin.returns.show', $refund->order_return_id) : null,
                'is_merged_qb' => (bool) $refund->is_merged_qb,
                'date' => $date,
                'status_html' => '<span class="' . $statusClass . '">' . $statusName . '</span>',
                'order_id' => $refund->order_id,
                'order_number' => '#' . $this->order_number($refund->order_id),
                'sales_channel' => $salesChannel,
                'refund_method' => $refundMethodHtml,
                'sub_total' => '$' . number_format($subTotal, 2),
                'shipping_fee' => '$' . number_format($shippingFee, 2),
                'tax' => '$' . number_format($tax, 2),
                'refund_total' => '$' . number_format($refundTotal, 2),
                'refunded_amount' => '$' . number_format($refundedAmount, 2),
            ];
        }

        return response()->json([
            'data' => $data,
            'current_page' => $refunds->currentPage(),
            'last_page' => $refunds->lastPage(),
            'total' => $refunds->total(),
        ]);
    }

    private function formatRefundMethodLabel(string $method): string
    {
        return match (strtolower(trim($method))) {
            'cash' => 'Cash',
            'card' => 'Card',
            'authorize_net' => 'Authorize.Net',
            'authorize_net_void' => 'Authorize.Net (Void)',
            'manual_card' => 'Manual Card',
            'manual_cash' => 'Manual Cash',
            'store_credit' => 'Store Credit',
            default => ucwords(str_replace('_', ' ', $method)),
        };
    }

    private function formatRefundMethodHtml(OrderReturnTransaction $refund, $order): string
    {
        $rawMethod = strtolower(trim((string) ($refund->payment_method ?? '')));
        $cardType = trim((string) (
            $refund->card_type
            ?: ($order?->orderPaymentDetail?->transaction_account_type ?? '')
            ?: ($order?->card_type ?? '')
        ));
        $cardTypeId = $order?->orderPaymentDetail?->card_type_id;
        $lastFour = trim((string) ($refund->card_last_four ?? ''));

        if ($rawMethod === 'cash' || $rawMethod === 'manual_cash' || (int) $refund->payment_method_id === 1) {
            return htmlspecialchars($this->formatRefundMethodLabel($rawMethod ?: 'cash'));
        }

        $cardHtml = '';
        if (stripos($cardType, 'visa') !== false || ($rawMethod !== 'cash' && $cardTypeId == 1)) {
            $cardHtml = '<img src="' . asset('assets/payments/visa_card.png') . '" alt="Visa" style="width: 18px; margin-right:5px;"> Visa';
        } elseif (stripos($cardType, 'master') !== false || ($rawMethod !== 'cash' && $cardTypeId == 2)) {
            $cardHtml = '<img src="' . asset('assets/payments/master_card.png') . '" alt="Mastercard" style="width: 18px; margin-right:5px;"> Mastercard';
        } elseif (stripos($cardType, 'american') !== false || stripos($cardType, 'amex') !== false || ($rawMethod !== 'cash' && $cardTypeId == 3)) {
            $cardHtml = '<img src="' . asset('assets/payments/american_express.png') . '" alt="American Express" style="width: 18px; margin-right:5px;"> American Express';
        }

        if ($cardHtml !== '') {
            if ($lastFour !== '') {
                $cardHtml .= ' <span style="color:#6c757d;">•••• ' . htmlspecialchars($lastFour) . '</span>';
            }
            if (in_array($rawMethod, ['authorize_net', 'authorize_net_void'], true)) {
                $label = $rawMethod === 'authorize_net_void' ? 'Void' : 'Authorize.Net';
                $cardHtml .= ' <small style="color:#6c757d;">(' . $label . ')</small>';
            }

            return $cardHtml;
        }

        $label = $this->formatRefundMethodLabel($rawMethod ?: ((int) $refund->payment_method_id === 2 ? 'card' : 'unknown'));
        if ($lastFour !== '') {
            $label .= ' •••• ' . $lastFour;
        }

        return htmlspecialchars($label);
    }
}
