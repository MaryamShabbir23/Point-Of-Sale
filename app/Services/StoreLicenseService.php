<?php

namespace App\Services;

use App\Models\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Per-store license management with optional remote validation.
 *
 * Offline-first: validates locally from the license.lic file.
 * When SYNC_SERVER_URL is set, pings the license server once per hour
 * and caches the result for SYNC_OFFLINE_GRACE_HOURS.
 */
class StoreLicenseService
{
    private int $gracePeriodHours;

    public function __construct(
        private readonly LicenseService $licenseService,
    ) {
        $this->gracePeriodHours = (int) config('sync.offline_grace_hours', 24);
    }

    /**
     * Generate and assign a license key to a store.
     * Saves the key to stores.license_key and returns it.
     */
    public function assignLicenseKey(Store $store): string
    {
        $key = 'STORE-' . strtoupper(Str::random(4)) . '-'
            . strtoupper(Str::random(4)) . '-'
            . strtoupper(Str::random(4)) . '-'
            . strtoupper(Str::random(4));

        $store->update(['license_key' => $key]);

        $this->clearCache($store);

        return $key;
    }

    /**
     * Validate the installation-level license + optionally remote-validate.
     *
     * Returns ['valid' => bool, 'error' => string|null, 'features' => array]
     */
    public function validate(?Store $store = null): array
    {
        // 1. Always check the local offline license first
        $localResult = $this->licenseService->validate();
        if (!$localResult['valid']) {
            return ['valid' => false, 'error' => $localResult['message'], 'features' => []];
        }

        // 2. If no remote server configured, trust local only
        $serverUrl = config('sync.server_url');
        if (!$serverUrl) {
            return ['valid' => true, 'error' => null, 'features' => []];
        }

        // 3. Check cached remote validation result
        $cacheKey = 'license_remote_' . ($store?->id ?? 'global');
        $cached   = Cache::get($cacheKey);
        if ($cached !== null) return $cached;

        // 4. Call remote license validation endpoint
        try {
            $response = Http::withToken(config('sync.server_token'))
                ->timeout(10)
                ->post("{$serverUrl}/api/license/validate", [
                    'store_uuid'  => $store?->uuid,
                    'license_key' => $store?->license_key,
                ]);

            $result = $response->successful()
                ? ['valid' => true,  'error' => null,           'features' => $response->json('features', [])]
                : ['valid' => false, 'error' => $response->json('message', 'License validation failed.'), 'features' => []];

        } catch (\Throwable $e) {
            Log::warning('License server unreachable — using grace period.', ['error' => $e->getMessage()]);
            $result = ['valid' => true, 'error' => 'offline_grace', 'features' => []];
        }

        Cache::put($cacheKey, $result, now()->addHour());
        return $result;
    }

    /**
     * Check whether a specific feature is enabled for a store.
     */
    public function hasFeature(?Store $store, string $feature): bool
    {
        $validation = $this->validate($store);
        if (!$validation['valid']) return false;
        if (empty($validation['features'])) return true;
        return in_array($feature, $validation['features'], true);
    }

    public function clearCache(?Store $store = null): void
    {
        Cache::forget('license_remote_' . ($store?->id ?? 'global'));
    }
}
