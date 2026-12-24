<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'color',
        'size',
        'attributes',
        'price',
        'compare_at_price',
        'stock',
        'weight',
        'is_active',
    ];

    protected $casts = [
        'attributes'       => 'array',      // Tự động chuyển cột JSON thành mảng PHP và ngược lại
        'price'            => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'weight'           => 'decimal:2',
        'stock'            => 'integer',
        'is_active'        => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function imagevaraiant(): HasOne{
        return $this->hasOne(ProductImage::class,'product_variant_id');
    }
}