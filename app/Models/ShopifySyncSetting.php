<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifySyncSetting extends Model
{
    protected $fillable = ['store','automatic_sync','updated_by','enabled_at'];
    protected $casts = ['automatic_sync'=>'boolean','enabled_at'=>'datetime'];
}
