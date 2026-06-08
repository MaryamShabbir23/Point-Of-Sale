<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('store_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->string('sku')->nullable()->after('barcode');
            $table->string('unit', 50)->default('pcs')->after('sku');
            $table->text('description')->nullable()->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'sku', 'unit', 'description']);
        });
    }
};
