<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Illuminate\Console\Command;

/**
 * php artisan license:activate --token=<64-char-hex>  [--days=365]
 *
 * Activates a license using an existing raw token.
 * Used when migrating to a new machine where the DB is already populated.
 */
class LicenseActivate extends Command
{
    protected $signature = 'license:activate
                            {--token=  : 64-character hex license token}
                            {--days=365 : Validity period in days from today}';

    protected $description = 'Activate license with an existing token (use after machine migration)';

    public function __construct(private LicenseService $licenseService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $token = $this->option('token');

        // Prompt interactively if --token not provided
        if (!$token) {
            $token = $this->secret('Paste the 64-character license token');
        }

        if (!$token || !preg_match('/^[0-9a-f]{64}$/', $token)) {
            $this->error('Invalid token format. Token must be exactly 64 lowercase hexadecimal characters.');
            return self::FAILURE;
        }

        $days = (int) $this->option('days');

        try {
            $this->licenseService->activate($token, $days);
            $this->info("License activated successfully. Valid for {$days} day(s).");
            $this->line('Run: php artisan license:info to verify.');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Activation failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
