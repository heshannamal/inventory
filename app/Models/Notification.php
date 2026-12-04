<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'notification_template_id',
        'target_notification_field',
        'notification_title',
        'modal_title',
        'notification_message',
        'category',
        'order_id',
        'inventory_order_id',
        'stock_adjustment_id',
        'shipping_label_id',
        'packing_slip_id',
        'action_url',
        'action_status',
        'is_urgent',
        'is_read',
        'is_mark',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'is_urgent' => 'integer',
        'is_read' => 'integer',
        'is_mark' => 'integer',
        'is_active' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function template()
    {
        return $this->belongsTo(NotificationTemplate::class, 'notification_template_id');
    }

    public function orderDetails()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function inventoryOrder()
    {
        return $this->belongsTo(InventoryOrder::class, 'inventory_order_id');
    }

    public function stockAdjustment()
    {
        return $this->belongsTo(StockAdjustment::class, 'stock_adjustment_id');
    }

    public function shippingLabel()
    {
        return $this->belongsTo(ShippingLabel::class, 'shipping_label_id');
    }

    public function packingSlip()
    {
        return $this->belongsTo(PackingSlip::class, 'packing_slip_id');
    }
}
