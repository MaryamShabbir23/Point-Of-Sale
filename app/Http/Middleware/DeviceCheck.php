<?php

namespace App\Http\Middleware;

use App\Services\DeviceFingerprintService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;

class DeviceCheck
{
    public function __construct(private DeviceFingerprintService $fingerprint) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return $next($request);
        }

        $admin     = Auth::guard('admin')->user();
        $deviceId  = $this->fingerprint->generate($request);

        if ($admin->current_device_id && !$this->fingerprint->matches($admin->current_device_id, $request)) {
            Auth::guard('admin')->logout();
            return redirect('admin/login')
                ->with('error_message', 'You have been logged out due to login from another device.');
        }

        return $next($request);
    }
}
