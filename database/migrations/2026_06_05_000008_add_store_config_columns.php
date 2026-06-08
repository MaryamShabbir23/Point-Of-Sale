<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('license_key')->nullable()->after('email');
            $table->string('timezone')->default('UTC')->after('license_key');
            $table->string('currency', 10)->default('USD')->after('timezone');
            $table->decimal('default_tax_rate', 5, 2)->default(0.00)->after('currency');
            $table->boolean('is_default')->default(false)->after('is_active');
        });

        // Mark store id=1 as default
        \DB::table('stores')->where('id', 1)->update(['is_default' => true]);
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['license_key', 'timezone', 'currency', 'default_tax_rate', 'is_default']);
        });
    }
};
