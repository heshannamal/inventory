<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderReturn extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'return_no',
        'order_id',
        'user_id',
        'processed_by',
        'authorized_by',
        'channel',
        'inventory_type_id',
        'sales_channel_id',
        'return_type',
        'status',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejection_reason',
        'received_at',
        'received_by',
        'inspected_at',
        'returned_sub_total',
        'returned_discount',
        'returned_tax',
        'sales_tax_rate',
        'return_credit_total',
        'exchange_sub_total',
        'exchange_discount',
        'exchange_tax',
        'net_tax_amount',
        'exchange_total',
        'net_amount',
        'refunded_amount',
        'additional_paid_amount',
        'processing_fee',
        'settlement_method',
        'return_shipping_label_id',
        'return_shipping_fee',
        'tracking_number',
        'carrier',
        'notes',
        'customer_notes',
        'admin_notes',
        'completed_at',
    ];

    protected $casts = [
        'returned_sub_total' => 'decimal:2',
        'returned_discount' => 'decimal:2',
        'returned_tax' => 'decimal:2',
        'sales_tax_rate' => 'decimal:4',
        'return_credit_total' => 'decimal:2',
        'exchange_sub_total' => 'decimal:2',
        'exchange_discount' => 'decimal:2',
        'exchange_tax' => 'decimal:2',
        'net_tax_amount' => 'decimal:2',
        'exchange_total' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'additional_paid_amount' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'return_shipping_fee' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'received_at' => 'datetime',
        'inspected_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function customerUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderReturnItem::class, 'order_return_id');
    }

    public function exchangeOrderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_return_id');
    }

    public function transactions()
    {
        return $this->hasMany(OrderReturnTransaction::class, 'order_return_id');
    }

    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function authorizedByUser()
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function receivedByUser()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function returnShippingLabel()
    {
        return $this->belongsTo(ShippingLabel::class, 'return_shipping_label_id');
    }

    public function proofs()
    {
        return $this->hasMany(OrderReturnProof::class, 'order_return_id')->orderByDesc('id');
    }
}
