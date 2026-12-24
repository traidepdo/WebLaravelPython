<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->restrictOnDelete();
        $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('short_description')->nullable();
        $table->longText('description')->nullable(); // Bài viết mô tả chi tiết (HTML)
        $table->decimal('base_price', 12, 2);
        $table->decimal('sale_price', 12, 2)->nullable(); // Giá khuyến mãi nếu có
        $table->unsignedInteger('views_count')->default(0);
        $table->unsignedInteger('sold_count')->default(0); // Tổng số lượng đã bán
        $table->boolean('is_featured')->default(false); // Sản phẩm nổi bật trang chủ
        $table->boolean('is_active')->default(true);
        // Các cột chuẩn SEO
        $table->string('meta_title')->nullable();
        $table->string('meta_description')->nullable();
        $table->softDeletes(); // Xóa mềm để không làm hỏng lịch sử đơn hàng cũ
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
