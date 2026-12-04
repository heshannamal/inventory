<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcNotificationTemplate extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'notification_templates';

    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(EcUser::class, 'notification_template_users', 'notification_template_id', 'user_id')
            ->withTimestamps();
    }
}
