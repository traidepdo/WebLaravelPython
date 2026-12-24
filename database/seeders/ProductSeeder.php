<?php

namespace Database\Seeders;

use App\Models\Categories;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu test cũ của 3 bảng này trước khi nạp mới (tránh trùng slug và SKU)
        ProductImage::query()->delete();
        ProductVariant::query()->delete();
        Product::withTrashed()->forceDelete(); // Xóa hẳn cả bản ghi đã softDelete

        $category = Categories::firstOrCreate(
            ['slug' => 'ao-thun'],
            ['name' => 'Áo Thun', 'is_active' => true]
        );

        for ($i = 1; $i <= 5; $i++) {
            $name = "Áo Polo Mẫu Số {$i}";

            $product = Product::create([
                'category_id' => $category->id,
                'name'        => $name,
                'slug'        => Str::slug($name),
                'base_price'  => 300000,
                'sale_price'  => 249000,
                'is_featured' => $i === 1,
                'is_active'   => true,
            ]);

            $product->images()->create([
                'product_variant_id' => null,
                'image_path'         => 'products/sample.jpg',
                'is_primary'         => true,
                'sort_order'         => 0,
            ]);

            $variant = $product->variants()->create([
                'sku'       => "POLO-{$i}-DEN",
                'color'     => 'Đen',
                'size'      => 'L',
                'price'     => 249000,
                'stock'     => 50,
                'is_active' => true,
            ]);

            $product->images()->create([
                'product_variant_id' => $variant->id,
                'image_path'         => 'products/variants/sample-black.jpg',
                'is_primary'         => false,
                'sort_order'         => 0,
            ]);
        }
    }
}