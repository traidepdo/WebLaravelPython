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
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        // Khóa ngoại tự tham chiếu để làm danh mục cha - con (VD: Thời trang -> Áo nam -> Áo thun)
        $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
        $table->string('name');
        $table->string('slug')->unique();
        $table->string('image')->nullable();
        $table->text('description')->nullable();
        $table->unsignedInteger('sort_order')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
