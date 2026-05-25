<?php

namespace App\Services;

use App\Models\LicenseSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

/**
 * LicenseService – core offline license management.
 *
 * Security model:
 *   • The raw token is generated with random_bytes(32) → 64-char hex.
 *   • The license FILE stores the token inside an AES-256-CBC encrypted
 *     JSON blob (Laravel Crypt, keyed by APP_KEY).
 *   • The DATABASE stores only SHA-256(token) — never the raw token.
 *   • An HMAC-SHA256 checksum (keyed with a derivative of APP_KEY) covers
 *     all payload fields, preventing tampering of the decrypted file content.
 *   • Comparisons use hash_equals() to prevent timing attacks.
 *
 * Validation chain (all must pass):
 *   1. License file exists on disk.
 *   2. File decrypts correctly (APP_KEY must match).
 *   3. HMAC checksum is valid (payload not tampered with).
 *   4. SHA-256(file token) matches DB stored hash → catches copy-paste installs.
 *   5. Expiry date has not passed.
 *   6. Status == "active".
 */
class LicenseService
{
    // Path relative to storage_path()
    private const LICENSE_FILE = 'license/license.lic';

    // DB keys
    public const KEY_TOKEN       = 'license_token';
    public const KEY_EXPIRES_AT  = 'license_expires_at';
    public const KEY_INSTALLED   = 'license_installed_at';
    public const KEY_STATUS      = 'license_status';

    // ------------------------------------------------------------------ //
    // Public API                                                           //
    // ------------------------------------------------------------------ //

    /**
     * Generate a brand-new license.
     *
     * • Creates/overwrites the license file.
     * • Upserts all license_settings rows in the database.
     * • Returns the raw token (display once to the admin; do NOT log it).
     *
     * @param  int  $validityDays  How many days until the license expires.
     * @return array{token: string, expires_at: string, installed_at: string}
     */
    public function generate(int $validityDays = 365): array
    {
        // 64-char cryptographically random hex token
        $token = bin2hex(random_bytes(32));
        $now   = Carbon::now();

        $payload = $this->buildPayload($token, $now, $now->copy()->addDays($validityDays));

        $this->writeFile($payload);
        $this->persistToDb($token, $payload);

        return [
            'token'        => $token,  // show once; store securely
            'expires_at'   => $payload['expires_at'],
            'installed_at' => $payload['installed_at'],
        ];
    }

    /**
     * Manually activate using an existing raw token (e.g. when migrating to
     * a new machine).  The caller supplies the raw token that was previously
     * displayed by generate().
     *
     * @param  string  $rawToken     64-char hex token from original installation.
     * @param  int     $validityDays Days until expiry from today.
     * @return bool
     *
     * @throws \InvalidArgumentException  If the token format is invalid.
     */
    public function activate(string $rawToken, int $validityDays = 365): bool
    {
        // Validate token format: must be exactly 64 lowercase hex chars
        if (!preg_match('/^[0-9a-f]{64}$/', $rawToken)) {
            throw new \InvalidArgumentException('Invalid license token format.');
        }

        $now     = Carbon::now();
        $payload = $this->buildPayload($rawToken, $now, $now->copy()->addDays($validityDays));

        $this->writeFile($payload);
        $this->persistToDb($rawToken, $payload);

        return true;
    }

    /**
     * Validate the current license.
     *
     * Returns ['valid' => true, 'data' => [...payload...]]
     *      or ['valid' => false, 'error' => 'error_code', 'message' => '...']
     */
    public function validate(): array
    {
        // 1. License file must exist
        if (!file_exists($this->licensePath())) {
            return $this->fail('license_missing', 'License file not found.');
        }

        // 2. Decrypt file
        try {
            $raw       = file_get_contents($this->licensePath());
            $decrypted = Crypt::decryptString($raw);
            $payload   = json_decode($decrypted, true);
        } catch (DecryptException) {
            return $this->fail('license_corrupted', 'License file is corrupted or was encrypted with a different key.');
        }

        if (!is_array($payload) || empty($payload['token'])) {
            return $this->fail('license_corrupted', 'License file structure is invalid.');
        }

        // 3. Verify HMAC checksum → detects manual editing after decryption
        $storedChecksum = $payload['checksum'] ?? '';
        $computed       = $this->computeChecksum($payload);
        if (!hash_equals($computed, $storedChecksum)) {
            return $this->fail('license_tampered', 'License file has been tampered with.');
        }

        // 4. Compare token hash against DB → detects copied license files
        $dbHash = LicenseSetting::get(self::KEY_TOKEN);
        if (!$dbHash || !hash_equals($dbHash, hash('sha256', $payload['token']))) {
            return $this->fail('license_mismatch', 'Unauthorized installation detected. License token does not match this installation.');
        }

        // 5. Check expiry
        if (Carbon::parse($payload['expires_at'])->isPast()) {
            return $this->fail('license_expired', 'License has expired on ' . $payload['expires_at'] . '.');
        }

        // 6. Check status
        if (($payload['status'] ?? '') !== 'active') {
            return $this->fail('license_inactive', 'License is not active.');
        }

        return ['valid' => true, 'data' => $payload];
    }

    /**
     * Return the decrypted payload from the license file, or null if invalid.
     * Useful for displaying license info in the admin panel.
     */
    public function getInfo(): ?array
    {
        $result = $this->validate();
        return $result['valid'] ? $result['data'] : null;
    }

    /**
     * Export the raw token from the current license file.
     * Use this when migrating to another machine:
     *   php artisan license:export  → copy the token → run activate on new machine.
     *
     * Returns null if the file cannot be read/decrypted.
     */
    public function exportToken(): ?string
    {
        if (!file_exists($this->licensePath())) {
            return null;
        }

        try {
            $raw     = file_get_contents($this->licensePath());
            $payload = json_decode(Crypt::decryptString($raw), true);
            return $payload['token'] ?? null;
        } catch (DecryptException) {
            return null;
        }
    }

    /**
     * Regenerate license for a completely new installation.
     * Clears all existing DB license rows first, then calls generate().
     */
    public function regenerate(int $validityDays = 365): array
    {
        // Wipe existing DB license data
        foreach ([self::KEY_TOKEN, self::KEY_EXPIRES_AT, self::KEY_INSTALLED, self::KEY_STATUS] as $key) {
            LicenseSetting::forget($key);
        }

        // Delete existing license file if present
        if (file_exists($this->licensePath())) {
            unlink($this->licensePath());
        }

        return $this->generate($validityDays);
    }

    // ------------------------------------------------------------------ //
    // Internal helpers                                                      //
    // ------------------------------------------------------------------ //

    /**
     * Build the license payload array (without checksum, then add it).
     */
    private function buildPayload(string $token, Carbon $installedAt, Carbon $expiresAt): array
    {
        $payload = [
            'token'        => $token,
            'installed_at' => $installedAt->toIso8601String(),
            'expires_at'   => $expiresAt->toIso8601String(),
            'status'       => 'active',
        ];

        // Append HMAC checksum last so it covers all other fields
        $payload['checksum'] = $this->computeChecksum($payload);

        return $payload;
    }

    /**
     * Compute HMAC-SHA256 over all payload fields except the checksum itself.
     * Keys are sorted before encoding to guarantee a consistent byte sequence.
     */
    private function computeChecksum(array $payload): string
    {
        $data = $payload;
        unset($data['checksum']); // exclude the checksum field from its own computation
        ksort($data);             // deterministic key order

        return hash_hmac('sha256', json_encode($data), $this->hmacKey());
    }

    /**
     * Derive an HMAC sub-key from APP_KEY so the HMAC secret is never
     * stored anywhere and depends on the application configuration.
     */
    private function hmacKey(): string
    {
        return hash('sha256', config('app.key') . ':license_hmac_v1');
    }

    /**
     * AES-256-CBC encrypt the payload and write it to the license file.
     */
    private function writeFile(array $payload): void
    {
        $dir = dirname($this->licensePath());
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $encrypted = Crypt::encryptString(json_encode($payload));
        file_put_contents($this->licensePath(), $encrypted);
    }

    /**
     * Persist license data into the license_settings table.
     * The raw token is NEVER stored – only its SHA-256 hash.
     */
    private function persistToDb(string $rawToken, array $payload): void
    {
        LicenseSetting::set(self::KEY_TOKEN,      hash('sha256', $rawToken));
        LicenseSetting::set(self::KEY_EXPIRES_AT,  $payload['expires_at']);
        LicenseSetting::set(self::KEY_INSTALLED,   $payload['installed_at']);
        LicenseSetting::set(self::KEY_STATUS,      'active');
    }

    /** Full path to the license file. */
    private function licensePath(): string
    {
        return storage_path(self::LICENSE_FILE);
    }

    /** Build a failed-validation response array. */
    private function fail(string $errorCode, string $message): array
    {
        return ['valid' => false, 'error' => $errorCode, 'message' => $message];
    }
}
