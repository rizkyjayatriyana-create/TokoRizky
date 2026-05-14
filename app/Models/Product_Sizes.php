<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product_Sizes extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'product_sizes';

    protected $fillable = [
        'size_name',
        'product_id'
    ];
}