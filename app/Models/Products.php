<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'base_price',
        'category_id',
        'brand_id',
        'is_active'
    ];

    protected $table = 'products';

    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'id');
    }
    public function images()
    {
        return $this->hasManyThrough(Product_Images::class, Products_Variants::class, 'product_id', 'variant_id', 'id', 'id');
    }
    public function sizes()
    {
        return $this->hasMany(Product_Sizes::class, 'size_name', 'id');
    }
    public function variants()
    {
        return $this->hasMany(Products_Variants::class, 'product_id', 'id');
    }
}
