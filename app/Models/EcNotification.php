<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcNotification extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'notifications';

    protected $guarded = [];
}
