<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Illuminate\Console\Command;

/**
 * php artisan license:generate [--days=365]
 *
 * First-time setup: generates a new license file and updates the database.
 * The raw token is displayed once – copy and store it in a secure location.
 */
class LicenseGenerate extends Command
{
    protected $signature = 'license:generate
                            {--days=365 : License validity in days}
                            {--force   : Skip confirmation prompt}';

    protected $description = 'Generate a new offline license for this installation';

    public function __construct(private LicenseService $licenseService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        // Warn if a valid license already exists
        $existing = $this->licenseService->validate();
        if ($existing['valid'] && !$this->option('force')) {
            $this->warn('A valid license already exists for this installation.');
            if (!$this->confirm('Generate a NEW license? (this will invalidate the current one)', false)) {
                $this->info('Aborted.');
                return self::SUCCESS;
            }
        }

        $days = (int) $this->option('days');

        $this->info("Generating license valid for {$days} day(s)…");

        try {
            $result = $this->licenseService->generate($days);
        } catch (\Exception $e) {
            $this->error('License generation failed: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->newLine();
        $this->line('╔══════════════════════════════════════════════════════════════════╗');
        $this->line('║               LICENSE GENERATED SUCCESSFULLY                    ║');
        $this->line('╠══════════════════════════════════════════════════════════════════╣');
        $this->line('║ RAW TOKEN (shown once – store in a safe place):                 ║');
        $this->line('║  ' . $result['token'] . '  ║');
        $this->line('╠══════════════════════════════════════════════════════════════════╣');
        $this->line('║ Installed : ' . str_pad($result['installed_at'], 55) . '║');
        $this->line('║ Expires   : ' . str_pad($result['expires_at'], 55) . '║');
        $this->line('╚══════════════════════════════════════════════════════════════════╝');
        $this->newLine();
        $this->warn('⚠  Save the token above now. It cannot be recovered later.');

        return self::SUCCESS;
    }
}
