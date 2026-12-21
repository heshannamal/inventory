<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAddedOrderItem extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'inventory_added_order_items';

    protected $fillable = [
        'inventory_added_order_id',
        'order_id',
        'order_item_id',
        'inventory_type_id',
        'inventory_type_name',
        'sent_by',
    ];

    public function inventoryAddedOrder()
    {
        return $this->belongsTo(InventoryAddedOrder::class, 'inventory_added_order_id', 'id');
    }

    public function inventoryType()
    {
        return $this->belongsTo(InventoryType::class, 'inventory_type_id', 'id');
    }
}
