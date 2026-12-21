<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturnItem extends Model
{
    protected $fillable = [
        'order_return_id',
        'order_item_id',
        'product_id',
        'sub_product_id',
        'size_id',
        'color_master_id',
        'quantity',
        'inspected_quantity',
        'unit_price',
        'prorated_discount',
        'prorated_tax',
        'refund_line_total',
        'reason',
        'condition',
        'inspection_notes',
        'restock',
        'restocked_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'inspected_quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'prorated_discount' => 'decimal:2',
        'prorated_tax' => 'decimal:2',
        'refund_line_total' => 'decimal:2',
        'restock' => 'boolean',
        'restocked_at' => 'datetime',
    ];

    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class, 'order_return_id');
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

    public function subProduct()
    {
        return $this->belongsTo(SubProductDbModel::class, 'sub_product_id', 'id')
            ->with(['productDetails']);
    }

    public function sizeDetail()
    {
        return $this->belongsTo(Size::class, 'size_id');
    }

    public function colorDetail()
    {
        return $this->belongsTo(ColorMaster::class, 'color_master_id');
    }
}
