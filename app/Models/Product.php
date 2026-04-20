<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'price',
        'description',
        'image_path',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
