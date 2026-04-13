<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'no_telp',
        'poin',
    ];

    public function sale() {
        return $this->hasMany(Sale::class);
    }
}
