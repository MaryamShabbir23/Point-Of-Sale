<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * Generates a stable device fingerprint that survives IP/UA changes.
 *
 * Strategy (server-side, without hardware access):
 *   - Primary:  hash of Accept-Language + platform + screen-size headers
 *               combined with a stable client-supplied device ID cookie.
 *   - Fallback: sha256(UserAgent + AcceptLanguage + IP-class /24).
 *
 * For Electron/Tauri clients, the device should send a hardware-derived
 * identifier in the X-Device-Id header (CPU serial, MAC, disk UUID, etc.).
 * That value is trusted and used directly when present.
 *
 * Note: True hardware fingerprinting requires client-side code in Electron/Tauri.
 * This service provides the server-side half of that contract.
 */
class DeviceFingerprintService
{
    public function generate(Request $request): string
    {
        // Electron/Tauri clients send a stable hardware-derived ID
        if ($hwId = $request->header('X-Device-Id')) {
            return hash('sha256', trim($hwId) . config('app.key'));
        }

        // Browser clients: use a persistent cookie set by JS on first visit
        if ($cookieId = $request->cookie('_did')) {
            return hash('sha256', $cookieId . config('app.key'));
        }

        // Fallback: combine UA + Accept-Language + IP /24 class
        $ua       = $request->header('User-Agent', '');
        $lang     = $request->header('Accept-Language', '');
        $ipClass  = $this->ipClass($request->ip());

        return hash('sha256', $ua . $lang . $ipClass . config('app.key'));
    }

    public function matches(string $stored, Request $request): bool
    {
        return hash_equals($stored, $this->generate($request));
    }

    private function ipClass(string $ip): string
    {
        // Use first 3 octets for IPv4 (survives DHCP within same network)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            return implode('.', array_slice($parts, 0, 3));
        }
        // For IPv6, use first 4 groups
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = explode(':', $ip);
            return implode(':', array_slice($parts, 0, 4));
        }
        return $ip;
    }
}
