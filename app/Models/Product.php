<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'colors',
        'sizes',
        'rating',
        'stock',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}