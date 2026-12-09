<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyStockMatch extends Model
{
    protected $table = 'shopify_stock_matches';

    protected $casts = [
        'initialized_at' => 'datetime',
        'initial_quantity' => 'integer',
        'sync_requested_at' => 'datetime',
        'paused_at' => 'datetime',
        'outbound_enabled_at' => 'datetime',
    ];
}
