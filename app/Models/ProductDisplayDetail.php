<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDisplayDetail extends Model
{
    protected $fillable = [
        'sub_product_id',
        'inventory_type_id',
        'product_name',
        'product_main_image',
        'product_sub_image_1',
        'product_sub_image_2',
        'product_sub_image_3',
        'product_price',
    ];

    public function subProduct()
    {
        return $this->belongsTo(SubProduct::class, 'sub_product_id', 'id');
    }

    public function inventoryType()
    {
        return $this->belongsTo(InventoryType::class, 'inventory_type_id', 'id');
    }

    public function getProductMainImageUrlAttribute()
    {
        return $this->product_main_image ? asset($this->product_main_image) : asset('assets/img/products/product_no_image.png');
    }

    public function getProductSubImage1UrlAttribute()
    {
        return $this->product_sub_image_1 ? asset($this->product_sub_image_1) : null;
    }

    public function getProductSubImage2UrlAttribute()
    {
        return $this->product_sub_image_2 ? asset($this->product_sub_image_2) : null;
    }

    public function getProductSubImage3UrlAttribute()
    {
        return $this->product_sub_image_3 ? asset($this->product_sub_image_3) : null;
    }
}
