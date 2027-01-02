<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    public const TEMPLATES = [
        'hero_banner' => 'Banner lớn + 1 sản phẩm',
        'split_two'   => 'Chia đôi 2 cột',
        'grid_four'   => 'Lưới sản phẩm',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner_image',
        'is_active',
        'show_on_home',
        'template',
        'builder_html',
        'builder_css',
        'builder_project',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'show_on_home' => 'boolean',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'collection_product')
            ->withPivot(['is_featured'])
            ->withTimestamps();
    }

    public function featuredProducts()
    {
        return $this->belongsToMany(Product::class, 'collection_product')
            ->wherePivot('is_featured', true)
            ->limit(2);
    }
}
