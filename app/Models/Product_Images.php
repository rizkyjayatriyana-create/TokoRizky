<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product_Images extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'variant_id',
        'image_url',
        'is_primary',
    ];

    protected $table = 'product_image';

    public function products()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
