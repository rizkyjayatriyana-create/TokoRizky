<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_items extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'variant_stock_id',
        'qty',
        'price',
    ];

    protected $table = 'order_items';
}
