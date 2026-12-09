<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyAutoMovement extends Model
{
    protected $fillable = ['store','stock_match_id','transaction_log_id','delta','status','request_key','request_data','attempted_at','error'];
    protected $casts = ['request_data'=>'array','attempted_at'=>'datetime'];
}
