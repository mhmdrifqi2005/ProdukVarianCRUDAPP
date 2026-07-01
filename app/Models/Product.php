<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nama_produk', 'harga', 'stok'];
    protected $table = 'product';
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}