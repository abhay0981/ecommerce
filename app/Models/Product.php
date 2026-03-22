<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'product_name', 'cat_id', 'sub_cat_id', 'variant', 'description', 'price', 'image', 'dis_price', 'add_ons', 'variant_id', 'vendor_id'
    ];

    public function vendor(){
        return $this->belongsTo(Vendor::class, 'id');
    }
    public function sub(){
        return $this->belongsTo(Subcategory::class, 'id', 'cat_id');
    }
}
