<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Store;
use Auth;
use Session;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('admin/login');
        }

        $admin = Auth::guard('admin')->user();

        // Regular admins: log out if their store has been deactivated
        if (!$admin->is_super_admin && $admin->store_id) {
            $store = Store::find($admin->store_id);
            if (!$store || !$store->is_active) {
                Auth::guard('admin')->logout();
                return redirect('admin/login')->with('error_message', 'Your store has been deactivated. Please contact the administrator.');
            }
        }

        // Super admin: clear selected store from session if it was deactivated
        if ($admin->is_super_admin) {
            $selectedId = Session::get('selected_store_id');
            if ($selectedId) {
                $selected = Store::find($selectedId);
                if (!$selected || !$selected->is_active) {
                    Session::forget('selected_store_id');
                    Session::forget('selected_store_name');
                }
            }
        }

        return $next($request);
    }
}
