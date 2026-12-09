<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyAutoSyncLog extends Model
{
    protected $fillable = ['store','action','status','message'];
}
