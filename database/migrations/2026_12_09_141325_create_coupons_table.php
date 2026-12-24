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
    Schema::create('coupons', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // VD: GIAM50K, TET2026
        $table->string('type')->default('fixed'); // 'fixed' (giảm tiền mặt) hoặc 'percent' (giảm %)
        $table->decimal('value', 12, 2); // Số tiền hoặc % giảm
        $table->decimal('min_order_amount', 12, 2)->default(0); // Giá trị đơn tối thiểu
        $table->decimal('max_discount_amount', 12, 2)->nullable(); // Giảm tối đa (khi giảm theo %)
        $table->unsignedInteger('usage_limit')->nullable(); // Tổng số lượt dùng tối đa
        $table->unsignedInteger('used_count')->default(0);
        $table->timestamp('starts_at')->nullable();
        $table->timestamp('expires_at')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
