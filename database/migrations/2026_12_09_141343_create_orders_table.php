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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->restrictOnDelete();
        $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
        $table->string('order_number')->unique();

        // Thông tin giao hàng (lưu cứng tại thời điểm đặt)
        $table->string('customer_name');
        $table->string('customer_email')->nullable();
        $table->string('customer_phone', 20);
        $table->text('shipping_address');

        // Chi tiết tài chính đơn hàng
        $table->decimal('subtotal', 12, 2); // Tổng tiền hàng trước giảm giá
        $table->decimal('shipping_fee', 12, 2)->default(0);
        $table->decimal('discount_amount', 12, 2)->default(0);
        $table->decimal('total_amount', 12, 2); // Tổng thanh toán cuối = subtotal + shipping_fee - discount_amount

        // Trạng thái & Vận chuyển
        $table->string('status')->default('pending')->index(); // pending, confirmed, processing, shipping, delivered, cancelled, refunded
        $table->string('payment_method')->default('cod'); // cod, vnpay, momo, bank_transfer
        $table->string('payment_status')->default('unpaid')->index(); // unpaid, paid, failed, refunded
        $table->string('tracking_code')->nullable(); // Mã vận đơn GHN / GHTK / ViettelPost
        $table->text('customer_note')->nullable();
        $table->text('admin_note')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
