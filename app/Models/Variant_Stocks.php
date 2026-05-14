<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variant_Stocks extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'variant_id',
        'stock',
    ];

    protected $table = 'variant_stocks';
}
