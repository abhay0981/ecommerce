<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order_table';
    protected $fillable = [
        'order_id',
        'price',
        'dis_price',
        'address',
        'status',
        'rating',
    ];
    public $timestamps = true;
}
