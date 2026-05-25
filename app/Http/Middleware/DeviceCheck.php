<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;

class DeviceCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if admin is authenticated
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            $currentDeviceId = sha1($request->userAgent() . $request->ip());

            // If stored device ID exists and doesn't match current, force logout
            if ($admin->current_device_id && $admin->current_device_id !== $currentDeviceId) {
                Auth::guard('admin')->logout();
                return redirect('admin/login')->with('error_message', 'You have been logged out due to login from another device.');
            }
        }

        return $next($request);
    }
}
