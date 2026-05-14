<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products_Variants extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'product_id',
        'variant_name',
        'color_code',
        'color_name',
    ];

    protected $table = 'products_variants';

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', 'id');
    }
}
