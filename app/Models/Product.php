<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    protected $table = 'product';
    use SoftDeletes;

     public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }

     public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by' , 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by' , 'id');
    }
}
