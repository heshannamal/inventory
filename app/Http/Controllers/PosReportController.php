<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyBalance;
use App\Models\Order;
use Carbon\Carbon;
use App\Exports\PosReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\DB;

class PosReportController extends Controller
{

    public function dailyBalance()
    {
        return app(PosDailyBalanceController::class)->index();
    }

    public function openDailyBalance(Request $request)
    {
        return app(PosDailyBalanceController::class)->open($request);
    }

    public function closeDailyBalance(Request $request)
    {
        return app(PosDailyBalanceController::class)->close($request);
    }

    public function posReports() {

        $orders = Order::with(
            'orderItems',
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail'
        )
        ->where('inventory_type_id', 5)
        ->where('sales_channel_id', 3)
        ->orderBy('id', 'DESC')
        ->get();

        return view('pages.pos.reports.index', [

            'orders' => $orders,
        ]);

    }

    private function applyDateFilter($query, $filter = null, $startDate = null, $endDate = null)
    {
        // =========================
        // 1. CUSTOM RANGE (PRIORITY)
        // =========================
        if ($startDate && $endDate) {

            $start = Carbon::parse($startDate)->startOfDay();
            $end   = Carbon::parse($endDate)->endOfDay();

            return $query->whereBetween('created_at', [$start, $end]);
        }

        // =========================
        // 2. PRESET FILTERS
        // =========================
        $now = Carbon::now();

        switch ($filter) {

            case 'today':
                return $query->whereDate('created_at', $now->toDateString());

            case 'yesterday':
                return $query->whereDate('created_at', $now->subDay()->toDateString());

            case 'this_week':
                return $query->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);

            case 'last_week':
                return $query->whereBetween('created_at', [
                    Carbon::now()->subWeek()->startOfWeek(),
                    Carbon::now()->subWeek()->endOfWeek()
                ]);

            case 'this_month':
                return $query->whereMonth('created_at', $now->month)
                            ->whereYear('created_at', $now->year);

            case 'last_month':
                $m = Carbon::now()->subMonth();
                return $query->whereMonth('created_at', $m->month)
                            ->whereYear('created_at', $m->year);

            case 'this_year':
                return $query->whereYear('created_at', $now->year);

            case 'last_year':
                return $query->whereYear('created_at', $now->subYear()->year);

            default:
                return $query;
        }
    }
    // =========================
    // ORDERS TABLE (AJAX)
    // =========================
    public function getPosOrders(Request $request)
    {
        $query = Order::query()
            ->where('inventory_type_id', 5)
            ->where('sales_channel_id', 3);

        if ($request->payment) {
            $query->where('payment_method', $request->payment);
        }

        if ($request->search_order) {
            $query->where('id', $request->search_order);
        }

        $this->applyDateFilter(
            $query,
            $request->date_filter,
            $request->start_date,
            $request->end_date
        );

        $perPage = 10;

        $orders = $query->orderBy('id', 'desc')
            ->paginate($perPage);

        return response()->json([
            'data' => $orders->items(),
            'current_page' => $orders->currentPage(),
            'last_page' => $orders->lastPage(),
            'total' => $orders->total(),
        ]);
    }

    // =========================
    // SUMMARY CARDS
    // =========================
    public function posReportsSummary(Request $request)
    {
        $query = Order::query()
            ->where('inventory_type_id', 5)
            ->where('sales_channel_id', 3);

        $this->applyDateFilter(
            $query,
            $request->date_filter,
            $request->start_date,
            $request->end_date
        );

        $orders = $query->get();

        $netTotalSales = $orders->sum(fn ($o) => $o->net_invoice_total);
        $grossTotalSales = $orders->sum('invoice_total');
        $netCashSales = $orders->where('payment_method', 'cash')->sum(fn ($o) => $o->net_invoice_total);
        $netCardSales = $orders->where('payment_method', 'card')->sum(fn ($o) => $o->net_invoice_total);
        $totalRefunded = $orders->sum('refunded_amount');

        return response()->json([
            'total_sales' => number_format($netTotalSales, 2),
            'gross_sales' => number_format($grossTotalSales, 2),
            'orders' => $orders->count(),
            'cash_sales' => number_format($netCashSales, 2),
            'card_sales' => number_format($netCardSales, 2),
            'total_refunded' => number_format($totalRefunded, 2),
        ]);
    }

    // =========================
    // CHARTS DATA
    // =========================
    public function getPosAnalytics(Request $request)
    {
        $baseOrdersQuery = Order::query()
            ->with('orderItems.subProduct')
            ->where('inventory_type_id', 5)
            ->where('sales_channel_id', 3);

        $this->applyDateFilter($baseOrdersQuery, $request->date_filter);

        $orders = $baseOrdersQuery
            ->orderBy('created_at', 'asc')
            ->get();

        // =========================
        // EMPTY STATE
        // =========================
        if ($orders->isEmpty()) {

            return response()->json([
                'salesTrend' => [
                    'labels' => [],
                    'datasets' => [[
                        'label' => 'Sales',
                        'data' => []
                    ]]
                ],

                'paymentMethods' => [
                    'labels' => ['Cash', 'Card'],
                    'datasets' => [[
                        'data' => [0, 0]
                    ]]
                ],

                'topProducts' => [
                    'labels' => [],
                    'datasets' => [[
                        'label' => 'Quantity Sold',
                        'data' => []
                    ]]
                ],

                'periodSales' => [
                    'title' => 'Sales Distribution',
                    'labels' => [],
                    'datasets' => [[
                        'label' => 'Sales',
                        'data' => []
                    ]]
                ]
            ]);
        }

        // =========================
        // SALES TREND
        // =========================
        $salesTrend = $orders
            ->groupBy(function ($order) {
                return $order->created_at->format('Y-m-d');
            })
            ->map(function ($rows, $date) {
                return [
                    'date' => $date,
                    'total' => round($rows->sum(fn ($o) => $o->net_invoice_total), 2)
                ];
            })
            ->sortBy('date')
            ->values();

        // =========================
        // PAYMENT METHODS
        // =========================
        $paymentMethods = [
            'labels' => ['Cash', 'Card'],
            'datasets' => [[
                'data' => [
                    round($orders->where('payment_method', 'cash')->sum(fn ($o) => $o->net_invoice_total), 2),
                    round($orders->where('payment_method', 'card')->sum(fn ($o) => $o->net_invoice_total), 2),
                ]
            ]]
        ];

        // =========================
        // TOP PRODUCTS
        // =========================
        $topProducts = $orders
            ->flatMap(function ($order) {
                return $order->orderItems;
            })
            ->groupBy('sub_product_id')
            ->map(function ($items) {

                $product = optional($items->first())->subProduct;

                return [
                    'name' => optional($product)->product_name ?? 'Unknown Product',
                    'qty' => $items->sum(fn ($it) => max(0, (int) $it->quantity - (int) ($it->returned_quantity ?? 0)))
                ];
            })
            ->sortByDesc('qty')
            ->take(5)
            ->values();

        // =========================
        // PERIOD SALES CHART
        // =========================
        $chartTitle = 'Average sales by time';
        $result = collect();

        /**
         * STEP 1: Group by hour (total sales per hour)
         */
        $hourlyTotals = $orders
            ->groupBy(fn($o) => $o->created_at->format('H'))
            ->map(fn($rows) => round($rows->sum(fn ($o) => $o->net_invoice_total), 2));

        /**
         * STEP 2: Find number of days in selected range
         */
        $startDate = $orders->min('created_at');
        $endDate = $orders->max('created_at');

        $days = 1;

        if ($startDate && $endDate) {
            $days = max(
                Carbon::parse($startDate)->startOfDay()
                    ->diffInDays(Carbon::parse($endDate)->startOfDay()) + 1,
                1
            );
        }

        /**
         * STEP 3: Build FULL 24 HOURS ARRAY (WITH AVERAGE)
         */
        for ($i = 0; $i < 24; $i++) {

            $hour = str_pad($i, 2, '0', STR_PAD_LEFT);

            $total = $hourlyTotals->get($hour, 0);

            $result->push([
                'label' => $hour . ':00',

                // 🔥 THIS IS WHAT YOU WANT
                'total' => round($total / $days, 2)
            ]);
        }

        // =========================
        // RESPONSE
        // =========================
        return response()->json([

            'salesTrend' => [
                'labels' => $salesTrend->pluck('date'),
                'datasets' => [[
                    'label' => 'Sales Amount',
                    'data' => $salesTrend->pluck('total')
                ]]
            ],

            'paymentMethods' => $paymentMethods,

            'topProducts' => [
                'labels' => $topProducts->pluck('name'),
                'datasets' => [[
                    'label' => 'Quantity Sold',
                    'data' => $topProducts->pluck('qty')
                ]]
            ],

            'periodSales' => [
                'title' => $chartTitle,
                'labels' => $result->pluck('label'),
                'datasets' => [[
                    'label' => 'Avg Sales Per Hour',
                    'data' => $result->pluck('total')
                ]]
            ]
        ]);
    }

    public function exportPosReport(Request $request)
    {
        $query = Order::with([
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail'
        ])
        ->where('inventory_type_id',5)
        ->where('sales_channel_id',3);

        if($request->payment){
            $query->where('payment_method',$request->payment);
        }

        if($request->search_order){
            $query->where('id',$request->search_order);
        }

        $this->applyDateFilter(
            $query,
            $request->date_filter,
            $request->start_date,
            $request->end_date
        );

        $orders = $query
            ->orderBy('id','DESC')
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'gross_sales' => $orders->sum('invoice_total'),
            'total_returned' => $orders->sum('returned_total'),
            'total_exchanged' => $orders->sum('exchange_total'),
            'total_refunded' => $orders->sum('refunded_amount'),
            'total_sales' => $orders->sum(fn ($o) => $o->net_invoice_total),
            'sub_total_sales' => $orders->sum(fn ($o) => $o->net_sub_total),
            'total_discount' => $orders->sum(fn ($o) => $o->net_discount_amount),
            'total_other_fee' => $orders->sum('other_fee'),
            'cash_sales' => $orders->where('payment_method', 'cash')->sum(fn ($o) => $o->net_invoice_total),
            'card_sales' => $orders->where('payment_method', 'card')->sum(fn ($o) => $o->net_invoice_total),
        ];


        if ($request->type == 'excel') {

            return Excel::download(
                new PosReportExport($orders, $summary),
                'pos-report.xlsx'
            );
        }

        if($request->type == 'pdf'){

            $pdf = PDF::loadView(
                'pages.pos.reports.download.pos_report_pdf',
                [
                    'orders' => $orders,
                    'summary' => $summary,
                    'request' => $request
                ]
            );

            return $pdf->download('pos-report.pdf');
        }
    }

}
