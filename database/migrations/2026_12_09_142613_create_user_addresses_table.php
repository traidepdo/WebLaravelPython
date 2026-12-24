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
    Schema::create('user_addresses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('recipient_name'); // Tên người nhận
        $table->string('recipient_phone', 20);
        $table->string('province'); // Tỉnh / Thành phố
        $table->string('district'); // Quận / Huyện
        $table->string('ward');     // Phường / Xã
        $table->string('street_address'); // Số nhà, tên đường
        $table->boolean('is_default')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
