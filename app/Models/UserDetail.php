<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $table = 'user_details';
    protected $fillable = [
        'user_id',
        'username',
        'address',
        'state', 
        'city',
        'pincode',
    ];
    public $timestamps = true;
}
