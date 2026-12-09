<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyOrderMatch extends Model
{
    protected $fillable = ['store', 'order_gid', 'source_key', 'order_id', 'order_number', 'shopify_created_at'];
    protected $casts = ['shopify_created_at' => 'datetime'];
}
