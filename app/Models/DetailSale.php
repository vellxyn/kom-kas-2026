<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSale extends Model
{
    protected $table = 'detail_sales';

    protected $fillable = [
        'sale_id',
        'product_id',
        'amount',
        'sub_total',
    ];

    public function sale() {
        return $this->belongsTo(Sale::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
