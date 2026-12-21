<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class PosOrderController extends Controller
{
    protected $posInventoryId;
    protected $posSalesChannelId;

    public function __construct()
    {
      $this->posInventoryId = config('app.pos_inventory_type_id', 4); // pos channel is 4
      $this->posSalesChannelId = config('app.pos_sales_channel_id', 4); // pos channel is 4
    }
    
    public function posOrder() {

        $orders = Order::with(
            'orderItems',
            'orderItems.subProduct',
            'orderItems.sizeDetail',
            'orderItems.colorDetail',
            'returns'
        )
        ->where('inventory_type_id', $this->posInventoryId)
        ->where('sales_channel_id', $this->posSalesChannelId)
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
