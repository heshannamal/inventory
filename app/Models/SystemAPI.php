<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemAPI extends Model
{
    use SoftDeletes;

    protected $table = 'system_a_p_i_s'; // your custom table name
    protected $fillable = [
        'name',
        'api_key',
        'api_token',
        'description',
        'is_active'
    ];
}
