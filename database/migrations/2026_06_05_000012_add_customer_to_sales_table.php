<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->after('cashier_id');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            $table->string('discount_type')->nullable()->after('note'); // 'percent' or 'fixed'
            $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_type');
            $table->enum('status', ['completed', 'refunded', 'void'])->default('completed')->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['customer_id', 'discount_type', 'discount_amount', 'status']);
        });
    }
};
