<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplateUser extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'notification_template_users';

    protected $fillable = [
        'notification_template_id',
        'user_id',
    ];

    public function template()
    {
        return $this->belongsTo(NotificationTemplate::class, 'notification_template_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
