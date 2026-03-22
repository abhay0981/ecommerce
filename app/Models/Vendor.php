<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vendor extends Model
{
    use HasFactory;
    protected $table = 'vendor_detail';
    protected $fillable = [
        'username', 'user_id', 'shop_name', 'gst', 'pan', 'pincode', 'state', 'city', 'address'
    ];
    public $timestamps = true;
}
