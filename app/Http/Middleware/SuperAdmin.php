<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->user()?->is_super_admin) {
            if ($request->ajax()) {
                return response()->json(['message' => 'Access denied. Super admin only.'], 403);
            }
            return redirect('admin/dashboard')
                ->with('error_message', 'Access denied. You do not have permission to access this page.');
        }

        return $next($request);
    }
}
