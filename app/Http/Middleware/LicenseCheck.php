<?php

namespace App\Http\Middleware;

use App\Services\LicenseService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * LicenseCheck Middleware
 *
 * Runs on every request to protected admin routes.
 * Calls LicenseService::validate() and blocks access on any failure.
 *
 * Error codes and their human-readable meanings:
 *   license_missing   → license file was deleted / never generated
 *   license_corrupted → file exists but cannot be decrypted (wrong APP_KEY?)
 *   license_tampered  → HMAC checksum failed – file was edited manually
 *   license_mismatch  → token hash in DB doesn't match file token
 *                       (file was copied from another installation)
 *   license_expired   → expiry date has passed
 *   license_inactive  → status field is not "active"
 */
class LicenseCheck
{
    public function __construct(private LicenseService $licenseService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $result = $this->licenseService->validate();

        if (!$result['valid']) {
            // JSON / API clients get a simple error body
            if ($request->expectsJson()) {
                return response()->json([
                    'error'   => 'Unauthorized installation detected.',
                    'code'    => $result['error'],
                    'message' => $result['message'],
                ], Response::HTTP_FORBIDDEN);
            }

            // Browser clients see a full blocked page
            return response(
                view('admin.license.blocked', [
                    'errorCode' => $result['error'],
                    'message'   => $result['message'],
                ]),
                Response::HTTP_FORBIDDEN
            );
        }

        return $next($request);
    }
}
