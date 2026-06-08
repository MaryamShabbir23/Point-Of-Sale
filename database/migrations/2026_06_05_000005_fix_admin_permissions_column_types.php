<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add temp integer columns
        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('section_id_new')->nullable()->after('id');
            $table->unsignedBigInteger('admin_id_new')->nullable()->after('section_id_new');
            $table->unsignedTinyInteger('admin_value_new')->default(0)->after('admin_id_new');
        });

        \DB::statement('UPDATE admin_permissions SET section_id_new = CAST(section_id AS UNSIGNED), admin_id_new = CAST(admin_id AS UNSIGNED), admin_value_new = CAST(admin_value AS UNSIGNED)');

        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->dropColumn(['section_id', 'admin_id', 'admin_value']);
        });

        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->renameColumn('section_id_new', 'section_id');
            $table->renameColumn('admin_id_new', 'admin_id');
            $table->renameColumn('admin_value_new', 'admin_value');
        });

        Schema::table('admin_permissions', function (Blueprint $table) {
            // Table already has timestamps — just add the index
            $table->index(['admin_id', 'section_id']);
        });
    }

    public function down(): void
    {
        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->dropIndex(['admin_id', 'section_id']);
            $table->string('section_id_old')->nullable()->after('id');
            $table->string('admin_id_old')->nullable()->after('section_id_old');
            $table->string('admin_value_old')->nullable()->after('admin_id_old');
        });

        \DB::statement('UPDATE admin_permissions SET section_id_old = CAST(section_id AS CHAR), admin_id_old = CAST(admin_id AS CHAR), admin_value_old = CAST(admin_value AS CHAR)');

        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->dropColumn(['section_id', 'admin_id', 'admin_value']);
        });

        Schema::table('admin_permissions', function (Blueprint $table) {
            $table->renameColumn('section_id_old', 'section_id');
            $table->renameColumn('admin_id_old', 'admin_id');
            $table->renameColumn('admin_value_old', 'admin_value');
        });
    }
};
