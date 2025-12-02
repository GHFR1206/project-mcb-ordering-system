<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'category_id', 'description', 'price','image','is_available', 'slug'];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
