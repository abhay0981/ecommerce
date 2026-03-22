<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Delivery extends Model
{
    use HasFactory;
    protected $table = 'delivery_person_details';
    protected $fillable = ['username', 'company_name', 'vehicle_no', 'licence_no', 'address', 'user_id'];
    public $timestamps = true;
}
