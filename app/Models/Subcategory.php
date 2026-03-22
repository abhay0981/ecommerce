<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Subcategory extends Model
{
    protected $table = 'sub_category';
    protected $fillable = ['cat_id', 'sub_cat_name'];

    public $timestamps = true;

    public function category(){
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }
}
