<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop the global unique index on barcode
            $table->dropUnique(['barcode']);
            // Add a composite unique index scoped to the store
            $table->unique(['store_id', 'barcode'], 'products_store_barcode_unique');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_store_barcode_unique');
            $table->unique(['barcode']);
        });
    }
};
