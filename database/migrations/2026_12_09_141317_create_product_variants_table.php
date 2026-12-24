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
    Schema::create('product_variants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')->constrained()->cascadeOnDelete();
        $table->string('sku')->unique(); // Mã kho hàng duy nhất (SKU)
        $table->string('color')->nullable();
        $table->string('size')->nullable();
        // Lưu thêm các thuộc tính mở rộng khác (VD: {"ram": "16GB", "ssd": "512GB"} hoặc {"material": "Cotton"})
        $table->json('attributes')->nullable();
        $table->decimal('price', 12, 2);
        $table->decimal('compare_at_price', 12, 2)->nullable(); // Giá gốc gạch ngang
        $table->unsignedInteger('stock')->default(0);
        $table->decimal('weight', 8, 2)->nullable(); // Cân nặng (gram) để tính phí ship
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
