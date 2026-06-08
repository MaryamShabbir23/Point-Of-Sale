<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tables that participate in offline sync
    private array $tables = [
        'products',
        'sales',
        'sale_items',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->enum('sync_status', ['pending', 'synced', 'failed'])->default('synced')->after('uuid');
                $t->timestamp('last_synced_at')->nullable()->after('sync_status');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn(['sync_status', 'last_synced_at']);
            });
        }
    }
};
