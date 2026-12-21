<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShippingLabel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'order_no',
        'direction',
        'order_return_id',
        'shipment_id',
        'shipping_name',
        'carrier',
        'selected_rate',
        'rate',
        'service',
        'estimated_days',
        'tracking_object_id',
        'tracking_number',
        'tracking_url',
        'label_url',
        'is_shipped',
        'is_shipping_removed',
    ];

    /**
     * Get the order that owns the shipping label.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the order return record if this is a return shipping label.
     */
    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class, 'order_return_id');
    }

    public function scopeOutbound($query)
    {
        return $query->where('direction', 'outbound');
    }

    public function scopeReturnLabel($query)
    {
        return $query->where('direction', 'return');
    }

    /**
     * Get the USPS shipment profile associated with this shipment.
     */
    public function uspsProfile()
    {
        return $this->hasOne(UspsShipmentProfile::class, 'shipping_label_id');
    }

    /**
     * Get the USPS label purchase attempts for this shipment.
     */
    public function uspsLabelAttempts()
    {
        return $this->hasMany(UspsLabelAttempt::class, 'shipping_label_id');
    }
}
