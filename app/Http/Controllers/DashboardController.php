<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\InventoryType;
use App\Models\MasterStock;
use App\Models\SalesChannel;
use App\Traits\OrderHelper;

class DashboardController extends Controller
{
    use OrderHelper;

    protected $posInventoryId;
    protected $posSalesChannelId;
    protected $sampleSalesChannelId;

    public function __construct()
    {
      $this->posInventoryId = config('app.pos_inventory_type_id', 4); // pos channel is 4
      $this->posSalesChannelId = config('app.pos_sales_channel_id', 4); // pos channel is 4
      $this->sampleSalesChannelId = config('app.sample_sales_channel_id', 1); // sample channel is 1
    }

    public function dashboard(){

        if (auth()->user()->can('manage dashboard')) {
            // Top 10 most selling products (by number of order items)
        $mostSellingProducts = OrderItem::selectRaw('sub_product_id, COUNT(*) as total_orders, SUM(GREATEST(0, quantity - COALESCE(returned_quantity, 0))) as total_quantity')
            ->whereNotNull('sub_product_id')
            ->groupBy('sub_product_id')
            ->orderByDesc('total_quantity')
            ->with('subProductDetail')
            ->take(5)
            ->get();
            //         foreach($mostSellingProducts as $item){
            //             dump($item->subProductDetail->mockup_img_1);
            //         }
            // dd();
        // 10 most recent unfulfilled orders
        $unfulfilledOrders = Order::with(['userDetails', 'shippingMethodDetail'])
            ->where('fulfillment_status', 0)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Summary chart data: total purchase amount by inventory type
        $now = Carbon::now();
        $startOfWeek = (clone $now)->startOfWeek();
        $startOfMonth = (clone $now)->startOfMonth();

        $netSubExpr = Order::netSubTotalSql('orders');

        $summaryWeek = Order::selectRaw("inventory_type_id, SUM({$netSubExpr}) as sub_total")
            ->whereBetween('created_at', [$startOfWeek, $now])
            ->groupBy('inventory_type_id')
            ->with('inventoryType')
            ->get();

        $summaryMonth = Order::selectRaw("inventory_type_id, SUM({$netSubExpr}) as sub_total")
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->groupBy('inventory_type_id')
            ->with('inventoryType')
            ->get();

        $summaryWeekData = $summaryWeek->map(function ($row) {
            return [
                'name' => optional($row->inventoryType)->name ?? 'Unknown',
                'sub_total' => (float) $row->sub_total,
            ];
        });

        $summaryMonthData = $summaryMonth->map(function ($row) {
            return [
                'name' => optional($row->inventoryType)->name ?? 'Unknown',
                'sub_total' => (float) $row->sub_total,
            ];
        });

        $odHelper = $this;

        return view('pages/dashboard/home', compact(
            'mostSellingProducts',
            'unfulfilledOrders',
            'summaryWeekData',
            'summaryMonthData',
            'odHelper'
        ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get summary data for custom date range
     */
    /**
     * Get order chart data for a given period and interval.
     *
     * Supported combinations:
     *   period=this_week   + interval=daily      → each day of the current week
     *   period=this_month  + interval=daily      → each day of the current month
     *   period=this_month  + interval=weekly     → each week of the current month
     *   period=this_year   + interval=monthly    → each month of the current year
     *   period=this_year   + interval=quarterly  → Q1–Q4 of the current year
     */
    public function getSummaryData(Request $request)
    {
        if (!auth()->user()->can('manage dashboard')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $period   = $request->input('period',   'this_month');
        $interval = $request->input('interval', 'weekly');

        $now = Carbon::now();

        // ── 1. Resolve date range & grouping expression ──────────────────────
        switch (true) {

            // Current week, grouped by day
            // case ($period === 'this_week' && $interval === 'daily'):
            //     $start      = (clone $now)->startOfWeek();
            //     $end        = (clone $now)->endOfWeek();
            //     $groupExpr  = "DATE_FORMAT(created_at, '%b %e')";
            //     $labelKey   = 'date_label';
            //     break;

            // Current month, grouped by day
            case ($period === 'this_month' && $interval === 'daily'):
                $start      = (clone $now)->startOfMonth();
                $end        = (clone $now)->endOfMonth();
                $groupExpr  = "DATE_FORMAT(created_at, '%b %e')";
                $labelKey   = 'date_label';
                break;

            // Current month, grouped by ISO week
            case ($period === 'this_month' && $interval === 'weekly'):
                $start      = (clone $now)->startOfMonth();
                $end        = (clone $now)->endOfMonth();
                $groupExpr  = "CONCAT('Wk ', WEEK(created_at, 3))";
                $labelKey   = 'date_label';
                break;

            // Current year, grouped by month
            case ($period === 'this_year' && $interval === 'monthly'):
                $start      = (clone $now)->startOfYear();
                $end        = (clone $now)->endOfYear();
                $groupExpr  = "DATE_FORMAT(created_at, '%b %Y')";
                $labelKey   = 'date_label';
                break;

            // Current year, grouped by quarter
            case ($period === 'this_year' && $interval === 'quarterly'):
                $start      = (clone $now)->startOfYear();
                $end        = (clone $now)->endOfYear();
                $groupExpr  = "CONCAT('Q', QUARTER(created_at), ' ', YEAR(created_at))";
                $labelKey   = 'date_label';
                break;

            // Fallback – same as this_month / daily
            default:
                $start      = (clone $now)->startOfMonth();
                $end        = (clone $now)->endOfMonth();
                $groupExpr  = "DATE_FORMAT(created_at, '%b %e')";
                $labelKey   = 'date_label';
                break;
        }

        // ── 2. Query orders, group by the chosen expression (net after returns/exchanges) ──
        $netInvoiceExpr = Order::netInvoiceTotalSql('orders');
        $rows = Order::selectRaw("
                {$groupExpr} AS date_label,
                SUM({$netInvoiceExpr}) AS total_orders
            ")
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->groupByRaw($groupExpr)
            ->orderByRaw("MIN(created_at)")
            ->get();

        // ── 3. Build Google Charts array format ──────────────────────────────
        $data = [['Date', 'Order']];
        if(count($rows) > 0){
            foreach ($rows as $row) {
                $data[] = [$row->date_label, (float) $row->total_orders];
            }
        }
        else{
            $data[] = [0, 0];
        }

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ]);
    }

    /**
     * Get summary stats for dashboard cards.
     */
    public function getCardData(Request $request)
    {
        if (!auth()->user()->can('manage dashboard')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $period = $request->input('period', 'this_month');
        $now = Carbon::now();

        if ($period === 'this_year') {
            $start = (clone $now)->startOfYear();
        } else {
            $start = (clone $now)->startOfMonth();
        }

        $end = (clone $now)->endOfDay();

        $netInvoiceExpr = Order::netInvoiceTotalSql('orders');

        // 1. POS Orders: orders where sales channel id is 3 (net after returns/exchanges)
        $posOrdersAmount = (float) (Order::where('sales_channel_id', $this->posSalesChannelId)
            ->whereBetween('created_at', [$start->startOfDay(), $end])
            ->selectRaw("SUM({$netInvoiceExpr}) as net_total")
            ->value('net_total') ?? 0);

        // 2. Ecommerce Orders: orders where sales channel id in 1 and 2 (net after returns/exchanges)
        $ecomOrdersAmount = (float) (Order::whereNotIn('sales_channel_id', [$this->posSalesChannelId, $this->sampleSalesChannelId])
            ->whereBetween('created_at', [$start->startOfDay(), $end])
            ->selectRaw("SUM({$netInvoiceExpr}) as net_total")
            ->value('net_total') ?? 0);

        // 3. Orders: with all orders count
        $allOrdersCount = Order::whereBetween('created_at', [$start->startOfDay(), $end])
            ->count();

        // 4. Out of stock product: where stock_qty = 0 in master_stocks
        $outOfStockCount = MasterStock::where('stock_qty', 0)->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'pos_orders_amount' => $posOrdersAmount,
                'pos_orders_amount_formatted' => '$' . number_format($posOrdersAmount, 2),
                'ecom_orders_amount' => $ecomOrdersAmount,
                'ecom_orders_amount_formatted' => '$' . number_format($ecomOrdersAmount, 2),
                'total_orders' => $allOrdersCount,
                'total_orders_formatted' => number_format($allOrdersCount),
                'out_of_stock' => $outOfStockCount,
                'out_of_stock_formatted' => number_format($outOfStockCount),
            ]
        ]);
    }
}
