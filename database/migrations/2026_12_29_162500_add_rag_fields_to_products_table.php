<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('material', 255)->nullable()->after('description');
            $table->text('care_instructions')->nullable()->after('material');
            $table->string('style', 255)->nullable()->after('care_instructions');
            $table->string('fit', 100)->nullable()->after('style');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['material', 'care_instructions', 'style', 'fit']);
        });
    }
};
