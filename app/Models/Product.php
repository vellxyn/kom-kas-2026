<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'price',
        'stock',
        'image',
    ];

    public function detailSale() {
        return $this->hasMany(DetailSale::class);
    }
}
