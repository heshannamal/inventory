<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderPaymentDetail;
use App\Models\InventoryType;
use App\Models\SalesChannel;
use Carbon\Carbon;
use App\Traits\OrderHelper;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesTaxReportExport;
use Illuminate\Support\Facades\DB;

class SalesTaxReportController extends Controller
{
    use OrderHelper;

    /**
     * Display the sales tax report page.
     */
    public function sales_tax_report()
    {
        if (auth()->user()->can('manage sales tax reports') || auth()->user()->can('manage payment reports')) {
            $inventoryTypes = InventoryType::orderBy('name')->where('is_active', 1)->get();
            $salesChannels = SalesChannel::orderBy('name')->where('is_active', 1)->get();

            return view('pages.sales_tax_report.index', compact('inventoryTypes', 'salesChannels'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get paginated sales tax data for each payment (JSON).
     */
    public function getSalesTaxReports(Request $request)
    {
        if (!auth()->user()->can('manage sales tax reports') && !auth()->user()->can('manage payment reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $baseQuery = OrderPaymentDetail::with(['order.inventoryType', 'order.salesChannel'])->where('is_refund', 0);

        // Filter: Inventory Type
        if ($request->has('inventory_type_id') && $request->inventory_type_id != 'all' && !empty($request->inventory_type_id)) {
            $baseQuery->whereHas('order', function ($q) use ($request) {
                $q->where('inventory_type_id', $request->inventory_type_id);
            });
        }

        // Filter: Sales Channel
        if ($request->has('sales_channel_id') && $request->sales_channel_id != 'all' && !empty($request->sales_channel_id)) {
            $baseQuery->whereHas('order', function ($q) use ($request) {
                $q->where('sales_channel_id', $request->sales_channel_id);
            });
        }

        // Filter: Tax status
        if ($request->has('tax_filter') && $request->tax_filter == 'with_tax') {
            $baseQuery->where(function ($q) {
                $q->where('sales_tax', '>', 0)
                  ->orWhereHas('order', function ($oq) {
                      $oq->where('sales_tax', '>', 0);
                  });
            });
        } elseif ($request->has('tax_filter') && $request->tax_filter == 'zero_tax') {
            $baseQuery->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->whereNull('sales_tax')->orWhere('sales_tax', '<=', 0);
                })->whereHas('order', function ($oq) {
                    $oq->whereNull('sales_tax')->orWhere('sales_tax', '<=', 0);
                });
            });
        }

        // Filter: Search
        if ($request->has('search') && !empty($request->search)) {
            $search = trim($request->search);
            $cleanSearch = ltrim($search, '#');
            $numericSearch = preg_replace('/[^0-9]/', '', $search);
            $orderIdVal = !empty($numericSearch) ? intval($numericSearch) : null;

            $baseQuery->where(function ($q) use ($search, $cleanSearch, $orderIdVal) {
                if ($orderIdVal) {
                    $q->where('order_id', $orderIdVal);
                } else {
                    $q->where('order_id', 'LIKE', "%{$cleanSearch}%");
                }
                $q->orWhere('sales_tax', 'LIKE', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search, $orderIdVal) {
                      if ($orderIdVal) {
                          $oq->where('id', $orderIdVal);
                      }
                      $oq->orWhere('sales_tax', 'LIKE', "%{$search}%")
                         ->orWhereHas('inventoryType', function ($iq) use ($search) {
                             $iq->where('name', 'LIKE', "%{$search}%");
                         })
                         ->orWhereHas('salesChannel', function ($sq) use ($search) {
                             $sq->where('name', 'LIKE', "%{$search}%");
                         });
                  });
            });
        }

        // Monthly and yearly card statistics
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfYear = $now->copy()->startOfYear();
        $endOfYear = $now->copy()->endOfYear();

        $taxExpr = "GREATEST(0, COALESCE(NULLIF(order_payment_details.sales_tax, 0), (SELECT sales_tax FROM orders WHERE orders.id = order_payment_details.order_id), 0) - COALESCE((SELECT returned_sales_tax FROM orders WHERE orders.id = order_payment_details.order_id), 0) + COALESCE((SELECT exchange_sales_tax FROM orders WHERE orders.id = order_payment_details.order_id), 0))";

        $monthQuery = clone $baseQuery;
        $monthQuery->whereBetween('order_payment_details.created_at', [$startOfMonth, $endOfMonth]);

        $yearQuery = clone $baseQuery;
        $yearQuery->whereBetween('order_payment_details.created_at', [$startOfYear, $endOfYear]);

        // Monthly cards
        $totalTaxMonth = floatval((clone $monthQuery)->selectRaw("SUM({$taxExpr}) as total_tax")->value('total_tax') ?? 0);
        $taxedCountMonth = (clone $monthQuery)->whereRaw("{$taxExpr} > 0")->count();
        $totalCountMonth = (clone $monthQuery)->count();
        $avgTaxMonth = $taxedCountMonth > 0 ? ($totalTaxMonth / $taxedCountMonth) : 0;

        // Yearly cards
        $totalTaxYear = floatval((clone $yearQuery)->selectRaw("SUM({$taxExpr}) as total_tax")->value('total_tax') ?? 0);
        $taxedCountYear = (clone $yearQuery)->whereRaw("{$taxExpr} > 0")->count();
        $totalCountYear = (clone $yearQuery)->count();
        $avgTaxYear = $taxedCountYear > 0 ? ($totalTaxYear / $taxedCountYear) : 0;

        // Date range filter for main table
        $query = clone $baseQuery;
        if (!empty($request->start_date)) {
            $query->whereDate('order_payment_details.created_at', '>=', $request->start_date);
        }
        if (!empty($request->end_date)) {
            $query->whereDate('order_payment_details.created_at', '<=', $request->end_date);
        }

        $query->orderBy('order_payment_details.created_at', 'desc');

        $perPage = $request->input('per_page', 10);
        $payments = $query->paginate($perPage);

        $data = [];
        foreach ($payments as $payment) {
            $order = $payment->order;
            $baseTax = floatval($payment->sales_tax > 0 ? $payment->sales_tax : ($order?->sales_tax ?? 0));
            $returnedTax = floatval($order?->returned_sales_tax ?? 0);
            $exchangeTax = floatval($order?->exchange_sales_tax ?? 0);
            $taxAmount = round(max(0, $baseTax - $returnedTax + $exchangeTax), 2);
            $payoutDate = Carbon::parse($payment->created_at)->format('d M, Y');
            $payoutTime = Carbon::parse($payment->created_at)->format('h:i A');

            $taxDisplay = '$' . number_format($taxAmount, 2);
            if ($returnedTax > 0 || $exchangeTax > 0) {
                $netTaxAdj = round($exchangeTax - $returnedTax, 2);
                $adjLabel = $netTaxAdj < 0
                    ? '<span class="text-danger">Ref: -$' . number_format(abs($netTaxAdj), 2) . '</span>'
                    : ($netTaxAdj > 0
                        ? '<span class="text-primary">Exch: +$' . number_format($netTaxAdj, 2) . '</span>'
                        : '<span>Even</span>');
                $taxDisplay = '<strong>$' . number_format($taxAmount, 2) . '</strong>'
                    . '<br><small class="text-muted">Orig: $' . number_format($baseTax, 2) . ' | ' . $adjLabel . '</small>';
            }

            $data[] = [
                'payout_date' => $payoutDate,
                'payout_time' => $payoutTime,
                'order_id' => $payment->order_id,
                'order_number' => '#' . $this->order_number($payment->order_id),
                'inventory_type' => $order && $order->inventoryType ? $order->inventoryType->name : 'N/A',
                'sales_channel' => $order && $order->salesChannel ? $order->salesChannel->name : 'N/A',
                'tax_amount' => $taxDisplay,
                'raw_tax' => $taxAmount,
            ];
        }

        return response()->json([
            'data' => $data,
            'current_page' => $payments->currentPage(),
            'last_page' => $payments->lastPage(),
            'from' => $payments->firstItem() ?? 0,
            'to' => $payments->lastItem() ?? 0,
            'total' => $payments->total(),
            'cards' => [
                'total_tax_month' => number_format($totalTaxMonth, 2),
                'total_tax_year' => number_format($totalTaxYear, 2),
                'taxed_count_month' => $taxedCountMonth,
                'taxed_count_year' => $taxedCountYear,
                'avg_tax_month' => number_format($avgTaxMonth, 2),
                'avg_tax_year' => number_format($avgTaxYear, 2),
                'total_count_month' => $totalCountMonth,
                'total_count_year' => $totalCountYear,
            ]
        ]);
    }

    /**
     * Export sales tax report to Excel.
     */
    public function export(Request $request)
    {
        if (!auth()->user()->can('manage sales tax reports') && !auth()->user()->can('manage payment reports')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $inventoryTypeId = $request->input('inventory_type_id');
        $salesChannelId = $request->input('sales_channel_id');
        $taxFilter = $request->input('tax_filter');
        $search = $request->input('search');

        $filename = 'sales_tax_report';
        if ($startDate && $endDate) {
            $startFormatted = Carbon::parse($startDate)->format('Y-m-d');
            $endFormatted = Carbon::parse($endDate)->format('Y-m-d');
            $filename .= '_' . $startFormatted . '_to_' . $endFormatted;
        }
        $filename .= '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new SalesTaxReportExport(
                $startDate,
                $endDate,
                $inventoryTypeId,
                $salesChannelId,
                $taxFilter,
                $search
            ),
            $filename
        );
    }
}
