<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'key',
        'value'
    ];
    protected $table = 'product_variant';
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}