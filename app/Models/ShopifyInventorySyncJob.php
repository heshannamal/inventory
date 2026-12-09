<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyInventorySyncJob extends Model
{
    protected $fillable = ['store', 'stock_match_id', 'transaction_log_id', 'delta', 'idempotency_key', 'status', 'attempts', 'next_attempt_at', 'first_attempt_at', 'last_error', 'request_data'];
    protected $casts = ['request_data' => 'array', 'first_attempt_at' => 'datetime', 'next_attempt_at' => 'datetime'];
}
