<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * php artisan license:info
 *
 * Display the current license status including validation result,
 * expiry date, and whether the file and DB are in sync.
 */
class LicenseInfo extends Command
{
    protected $signature = 'license:info';

    protected $description = 'Display current license status and information';

    public function __construct(private LicenseService $licenseService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->newLine();
        $this->line('=== POS System – License Information ===');
        $this->newLine();

        $result = $this->licenseService->validate();

        if (!$result['valid']) {
            $this->error('LICENSE STATUS: INVALID');
            $this->newLine();
            $this->line('  Error Code : ' . $result['error']);
            $this->line('  Message    : ' . $result['message']);
            $this->newLine();
            $this->line('To fix, run: php artisan license:generate');
            return self::FAILURE;
        }

        $data      = $result['data'];
        $expiresAt = Carbon::parse($data['expires_at']);
        $daysLeft  = (int) now()->diffInDays($expiresAt, false);

        $this->info('LICENSE STATUS: VALID ✔');
        $this->newLine();

        $this->table(
            ['Field', 'Value'],
            [
                ['Status',       $data['status']],
                ['Installed At', $data['installed_at']],
                ['Expires At',   $data['expires_at']],
                ['Days Remaining', $daysLeft > 0 ? $daysLeft . ' day(s)' : 'EXPIRED'],
            ]
        );

        if ($daysLeft <= 30) {
            $this->warn("⚠  License expires in {$daysLeft} day(s). Consider renewing soon.");
        }

        return self::SUCCESS;
    }
}
