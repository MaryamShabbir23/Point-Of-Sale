<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->whereNull('store_id')->update(['store_id' => 1]);
        DB::table('sales')->whereNull('store_id')->update(['store_id' => 1]);

        // Products: drop SET NULL FK → make NOT NULL → re-add RESTRICT FK
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('store_id')->nullable(false)->change();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('restrict');
        });

        // Sales: same treatment
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
        });
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('store_id')->nullable(false)->change();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->unsignedBigInteger('store_id')->nullable()->change();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('set null');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->unsignedBigInteger('store_id')->nullable()->change();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('set null');
        });
    }
};
