<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * License Settings Table
 *
 * Stores license-related key/value pairs:
 *   license_token     → SHA-256 hash of the raw token (never stored plain)
 *   license_expires_at → ISO-8601 expiry timestamp
 *   license_installed_at → ISO-8601 installation timestamp
 *   license_status    → "active" | "inactive"
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('license_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();   // setting key
            $table->text('value')->nullable(); // setting value
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_settings');
    }
};
