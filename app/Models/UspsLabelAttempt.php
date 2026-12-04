<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UspsLabelAttempt extends Model
{
    protected $table = 'usps_label_attempts';

    protected $fillable = [
        'shipping_label_id',
        'request_uuid',
        'label_type',
        'state',
        'tracking_number',
        'error_code',
        'error_message',
    ];

    public function shippingLabel()
    {
        return $this->belongsTo(ShippingLabel::class, 'shipping_label_id');
    }

    public function profile()
    {
        return $this->belongsTo(UspsShipmentProfile::class, 'shipping_label_id', 'shipping_label_id');
    }
}
