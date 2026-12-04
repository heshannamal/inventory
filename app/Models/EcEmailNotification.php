<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcEmailNotification extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'email_notifications';

    protected $guarded = [];
}
