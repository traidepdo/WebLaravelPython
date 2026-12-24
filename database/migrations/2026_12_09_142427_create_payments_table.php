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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->string('transaction_id')->nullable()->unique(); // Mã giao dịch từ cổng VNPay / Momo
        $table->string('gateway'); // cod, vnpay, momo
        $table->decimal('amount', 12, 2);
        $table->string('status')->default('pending'); // pending, success, failed, refunded
        $table->json('payload')->nullable(); // Lưu toàn bộ response JSON từ cổng thanh toán để đối soát
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
