<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class PosOrderController extends Controller
{
    public function posOrder() {

        $orders = Order::with(
            'orderItems',
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns'
        )
        ->where('inventory_type_id', 5)
        ->where('sales_channel_id', 3)
        ->orderBy('id', 'DESC')
        ->get();

        return view('pages.pos.pos_order.index', [
            'orders' => $orders,
        ]);
    }

    public function getOrderDetails($id)
    {
        $order = Order::with(
            'orderItems',
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns.items.subProduct',
            'returns.items.sizeDetail',
            'returns.items.colorDetail',
            'returns.exchangeOrderItems.subProduct',
            'returns.transactions',
            'returns.processedByUser:id,name'
        )->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }
}
