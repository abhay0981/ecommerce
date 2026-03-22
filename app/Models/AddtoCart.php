<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddtoCart extends Model
{
    protected $table = 'add_to_cart';
    protected $fillable = [
        'product_id',
        'qty',
        'user_id',
        'vendor_id',
        'added_date',
        'product_variant_id',
    ];
    public $timestamps = true;
}
