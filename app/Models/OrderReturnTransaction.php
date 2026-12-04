<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturnTransaction extends Model
{
    protected $fillable = [
        'order_return_id',
        'order_id',
        'direction',
        'payment_method_id',
        'payment_method',
        'amount',
        'processing_fee',
        'customer_cash',
        'change_amount',
        'card_type',
        'card_last_four',
        'gateway_transaction_id',
        'gateway_response_code',
        'is_merged_qb',
        'processed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'customer_cash' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'is_merged_qb' => 'boolean',
    ];

    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class, 'order_return_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
