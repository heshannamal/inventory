<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyOptionMatch extends Model
{
    protected $fillable = ['store', 'kind', 'remote_value', 'local_id', 'match_key'];
}
