<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Illuminate\Console\Command;

/**
 * php artisan license:export
 *
 * Decrypts the license file and prints the raw token.
 * Use this when migrating to a new machine:
 *
 *   1. On the OLD machine: php artisan license:export  → copy token
 *   2. On the NEW machine: php artisan license:activate --token=<token>
 *      OR use the web UI: Admin → License → Activate
 *
 * Security: only run this on the server console; the token must not be
 * transmitted over insecure channels.
 */
class LicenseExport extends Command
{
    protected $signature = 'license:export';

    protected $description = 'Export the raw license token (use for machine migration)';

    public function __construct(private LicenseService $licenseService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->warn('⚠  This will display the raw license token. Ensure no one else can see your screen.');
        if (!$this->confirm('Continue?', false)) {
            $this->info('Aborted.');
            return self::SUCCESS;
        }

        $token = $this->licenseService->exportToken();

        if (!$token) {
            $this->error('Could not read token. License file may be missing or corrupted.');
            $this->line('Run: php artisan license:info for details.');
            return self::FAILURE;
        }

        $this->newLine();
        $this->line('╔══════════════════════════════════════════════════════════════════╗');
        $this->line('║                      LICENSE TOKEN EXPORT                       ║');
        $this->line('╠══════════════════════════════════════════════════════════════════╣');
        $this->line('║ ' . $token . ' ║');
        $this->line('╚══════════════════════════════════════════════════════════════════╝');
        $this->newLine();
        $this->warn('Copy this token and use it to activate the license on the new machine.');
        $this->line('  Web UI  : Admin → License → Activate → paste token');
        $this->line('  Artisan : php artisan license:activate --token=<token>');

        return self::SUCCESS;
    }
}
