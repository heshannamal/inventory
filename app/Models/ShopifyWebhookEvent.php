<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyWebhookEvent extends Model
{
    protected $fillable = ['store', 'event_id', 'event_key', 'topic', 'status', 'order_gid', 'payload'];
    protected $hidden = ['payload'];
    protected $casts = ['payload' => 'encrypted:array'];
}
