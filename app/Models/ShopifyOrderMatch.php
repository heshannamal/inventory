<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyOrderMatch extends Model
{
    protected $fillable = ['store', 'order_gid', 'source_key', 'order_id', 'order_number', 'shopify_created_at','automatic'];
    protected $casts = ['shopify_created_at' => 'datetime', 'automatic' => 'boolean'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
