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
        Schema::table('collections', function (Blueprint $table) {
            $table->longText('builder_html')->nullable();
            $table->longText('builder_css')->nullable();
            $table->longText('builder_project')->nullable(); // JSON trạng thái gốc để mở lại sửa tiếp
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 255)->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            //
        });
    }
};
