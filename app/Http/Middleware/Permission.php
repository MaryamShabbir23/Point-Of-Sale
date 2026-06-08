<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Permission
{
    /**
     * Usage in routes:
     *   ->middleware('permission:7')          read access to section 7
     *   ->middleware('permission:7,write')    write access to section 7
     */
    public function handle(Request $request, Closure $next, int $sectionId, string $type = 'read'): Response
    {
        if (!getModulePermission($sectionId, $type)) {
            if ($request->ajax()) {
                return response()->json(['message' => 'You do not have permission to perform this action.'], 403);
            }

            return redirect('admin/dashboard')
                ->with('error_message', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
