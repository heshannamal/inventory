<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NotificationTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'notification_templates';

    protected $fillable = [
        'name',
        'template_key',
        'function_name',
        'controller',
        'title',
        'modal_title',
        'notification_body',
        'modal_footer',
        'confirm_route',
        'reject_route',
        'description',
        'is_active',
        'notify_inventory_users',
        'notify_order_user',
    ];

    protected $casts = [
        'is_active' => 'integer',
        'notify_inventory_users' => 'integer',
        'notify_order_user' => 'integer',
    ];

    /**
     * Users assigned to receive this notification template.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'notification_template_users', 'notification_template_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Pivot records for this template.
     */
    public function templateUsers()
    {
        return $this->hasMany(NotificationTemplateUser::class, 'notification_template_id');
    }
}
