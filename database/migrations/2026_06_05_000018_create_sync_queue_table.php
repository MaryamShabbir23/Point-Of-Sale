<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sync_queue', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id')->index();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('cascade');
            // The entity type (e.g., 'Sale', 'Customer', 'StockMovement')
            $table->string('entity_type')->index();
            // UUID of the entity being synced
            $table->uuid('entity_uuid')->index();
            // Action: create, update, delete
            $table->enum('action', ['create', 'update', 'delete'])->index();
            // JSON payload of the entity state at time of queue
            $table->longText('payload');
            // Processing status
            $table->enum('status', ['pending', 'processing', 'synced', 'failed'])->default('pending')->index();
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('last_attempted_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['store_id', 'status', 'entity_type']);
        });

        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id')->index();
            $table->foreign('store_id')->references('id')->on('stores')->onDelete('cascade');
            $table->enum('direction', ['upload', 'download']);
            $table->string('entity_type');
            $table->timestamp('sync_started_at');
            $table->timestamp('sync_completed_at')->nullable();
            $table->unsignedInteger('records_processed')->default(0);
            $table->unsignedInteger('records_succeeded')->default(0);
            $table->unsignedInteger('records_failed')->default(0);
            $table->enum('status', ['running', 'completed', 'failed'])->default('running');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('sync_queue');
    }
};
