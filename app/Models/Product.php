<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Categories;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'short_description',
        'description',
        'material',
        'care_instructions',
        'style',
        'fit',
        'base_price',
        'sale_price',
        'views_count',
        'sold_count',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
        'sku',
    ];

    // Tự động ép kiểu dữ liệu khi lấy ra từ DB (rất hữu ích khi trả về JSON cho API)
    protected $casts = [
        'base_price'  => 'decimal:2',
        'sale_price'  => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        // Đổi Category::class thành Categories::class nếu file Model của bạn tên là Categories.php
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
    public function variants(): HasMany {
        return $this->hasMany(ProductVariant::class,'product_id');
    }
    public function images(): HasMany {
        return $this->hasMany(ProductImage::class,'product_id');
    }
    public function primaryImage(): HasOne{
        return $this->hasOne(ProductImage::class,"product_id")->where("is_primary", true);
    }
    public function multiImages(): HasMany {
        return $this->hasMany(ProductImage::class,"product_id")->where("is_primary", false);
    }
    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_product')
            ->withPivot(['is_featured'])
            ->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    protected static function booted(): void
    {
        $clearSearchIndex = static function (): void {
            cache()->forget('luxe_search_index');
        };

        static::created($clearSearchIndex);
        static::updated($clearSearchIndex);
        static::deleted($clearSearchIndex);
    }

}