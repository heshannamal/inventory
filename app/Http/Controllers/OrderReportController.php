<?php

namespace App\Http\Controllers;

use App\Exports\OrderReportExport;
use App\Models\InventoryType;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SalesChannel;
use App\Models\ShippingMethod;
use App\Models\SubProduct;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;

class OrderReportController extends Controller
{
    public function order_report(Request $request)
    {
        // Reuse "manage order reports" permission so existing roles continue to work
        if (Gate::allows('manage order reports')) {
            $salesChannnels = SalesChannel::orderBy('name')->where('is_active', 1)->get();
            $shippingMethods = ShippingMethod::orderBy('name')->where('is_active', 1)->get();

            return view('pages.order_reports.index', compact(
                'salesChannnels',
                'shippingMethods'
            ));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Get paginated orders for the report (JSON).
     */
    public function getOrders(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $perPage = $request->input('per_page', 15);
        $page = $request->input('page', 1);
        // $customerId = $request->input('customer_id');
        $search = $request->input('search');
        $salesChannelId = $request->input('sales_channel_id');
        // $paymentStatus = $request->input('payment_status');
        $fulfillmentStatus = $request->input('fulfillment_status');
        $shippingMethodId = $request->input('shipping_method_id');
        // $productId = $request->input('product_id');
        // $subProductId = $request->input('sub_product_id');

        $query = Order::with([
            'userDetails',
            'shippingMethodDetail',
            'paymentMethodDetail',
            'inventoryType',
            'salesChannel',
        ])->orderBy('created_at', 'desc');

        // Apply date filter
        if ($startDate && $endDate) {
            $start = Carbon::parse($startDate)->startOfDay();
            $end = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('created_at', [$start, $end]);
        }


        if ($search) {
            $customerSrIds = User::where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->pluck('id');

            $productSrIds = Product::where('product_name', 'like', '%' . $search . '%')
                ->pluck('id');

            $subProductSrIds = SubProduct::where('product_name', 'like', '%' . $search . '%')
                ->pluck('id');

            $query->where(function ($q) use ($customerSrIds, $productSrIds, $subProductSrIds) {
                if ($customerSrIds) {
                    $q->orWhereIn('user_id', $customerSrIds);
                }
                if ($productSrIds) {
                    $q->orWhereHas('orderItems', function ($q) use ($productSrIds) {
                        $q->whereIn('product_id', $productSrIds);
                    });
                }
                if ($subProductSrIds) {
                    $q->orWhereHas('orderItems', function ($q) use ($subProductSrIds) {
                        $q->whereIn('sub_product_id', $subProductSrIds);
                    });
                }
            });

        }

        if ($salesChannelId) {
            $query->where('sales_channel_id', $salesChannelId);
        }

        // if ($paymentStatus !== null && $paymentStatus !== '' && $paymentStatus !== 'all') {
        //     $query->where('payment_status', (int) $paymentStatus);
        // }

        if ($fulfillmentStatus !== null && $fulfillmentStatus !== '' && $fulfillmentStatus !== 'all') {
            $query->where('fulfillment_status', (int) $fulfillmentStatus);
        }

        if ($shippingMethodId) {
            $query->where('shipping_method_id', $shippingMethodId);
        }

        $orders = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $orders->items(),
            'current_page' => $orders->currentPage(),
            'last_page' => $orders->lastPage(),
            'per_page' => $orders->perPage(),
            'total' => $orders->total(),
            'from' => $orders->firstItem(),
            'to' => $orders->lastItem(),
        ]);
    }

    public function getSummary(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $now = Carbon::now();
        $thisMonthStart = (clone $now)->startOfMonth();
        $thisYearStart = (clone $now)->startOfYear();

        $stats = [
            'all' => [
                'month' => Order::whereBetween('created_at', [$thisMonthStart, $now])->count(),
                'year' => Order::whereBetween('created_at', [$thisYearStart, $now])->count(),
            ],
            'complete' => [
                // Assuming Fulfilled (fulfillment_status = 1) is "Complete"
                'month' => Order::where('fulfillment_status', 1)->whereBetween('created_at', [$thisMonthStart, $now])->count(),
                'year' => Order::where('fulfillment_status', 1)->whereBetween('created_at', [$thisYearStart, $now])->count(),
            ],
            'pending' => [
                // Assuming Unfulfilled (fulfillment_status = 0) is "Pending"
                'month' => Order::where('fulfillment_status', 0)->whereBetween('created_at', [$thisMonthStart, $now])->count(),
                'year' => Order::where('fulfillment_status', 0)->whereBetween('created_at', [$thisYearStart, $now])->count(),
            ],
            'cancel' => [
                // Assuming soft-deleted orders are "Cancelled"
                'month' => Order::onlyTrashed()->whereBetween('deleted_at', [$thisMonthStart, $now])->count(),
                'year' => Order::onlyTrashed()->whereBetween('deleted_at', [$thisYearStart, $now])->count(),
            ],
            'sales' => [
                'month' => (float) (Order::whereBetween('created_at', [$thisMonthStart, $now])
                    ->selectRaw('SUM(' . Order::netSubTotalSql('orders') . ') as net_sub')
                    ->value('net_sub') ?? 0),
                'year' => (float) (Order::whereBetween('created_at', [$thisYearStart, $now])
                    ->selectRaw('SUM(' . Order::netSubTotalSql('orders') . ') as net_sub')
                    ->value('net_sub') ?? 0),
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Get items for a specific order (JSON).
     */
    public function getOrderItems($orderId)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $items = OrderItem::with([
            'productDetail',
            'subProductDetail',
            'sizeDetail',
            'colorDetail',
        ])->where('order_id', $orderId)->get();

        return response()->json([
            'data' => $items,
        ]);
    }

    /**
     * Search customers for Select2.
     */
    public function searchCustomers(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = User::query();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->orderBy('name')->limit(20)->get();

        $results = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'text' => $user->name . ' (' . $user->email . ')',
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Search products for Select2.
     */
    public function searchProducts(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = Product::query();
        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        $products = $query->orderBy('product_name')->limit(20)->get();

        $results = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'text' => $product->product_name,
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Search sub products for Select2.
     */
    public function searchSubProducts(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $search = $request->input('search');

        $query = SubProduct::query();
        if ($search) {
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        $subProducts = $query->orderBy('product_name')->limit(20)->get();

        $results = $subProducts->map(function ($subProduct) {
            return [
                'id' => $subProduct->id,
                'text' => $subProduct->product_name,
            ];
        });

        return response()->json(['results' => $results]);
    }

    /**
     * Export detailed orders and order items to Excel for the selected date range.
     */
    public function export(Request $request)
    {
        if (!Gate::allows('manage order reports')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        // $customerId = $request->input('customer_id');
        $search = $request->input('search');
        $salesChannelId = $request->input('sales_channel_id');
        // $paymentStatus = $request->input('payment_status');
        $fulfillmentStatus = $request->input('fulfillment_status');
        $shippingMethodId = $request->input('shipping_method_id');
        // $productId = $request->input('product_id');
        // $subProductId = $request->input('sub_product_id');

        $filename = 'order_report';
        if ($startDate && $endDate) {
            $startFormatted = Carbon::parse($startDate)->format('Y-m-d');
            $endFormatted = Carbon::parse($endDate)->format('Y-m-d');
            $filename .= '_' . $startFormatted . '_to_' . $endFormatted;
        }
        $filename .= '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(
            new OrderReportExport(
                $startDate,
                $endDate,
                // $customerId,
                $search,
                $salesChannelId,
                // $paymentStatus,
                $fulfillmentStatus,
                $shippingMethodId,
                // $productId,
                // $subProductId
            ),
            $filename
        );
    }
}
