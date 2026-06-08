<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * Injectable replacement for the global currentStoreId() helper.
 * Determines the active store scope for the currently authenticated admin.
 */
class StoreContextService
{
    public function currentStoreId(): ?int
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) return null;

        if ($admin->is_super_admin) {
            $id = Session::get('selected_store_id');
            return $id ? (int) $id : null;
        }

        return $admin->store_id ? (int) $admin->store_id : null;
    }

    public function currentAdmin()
    {
        return Auth::guard('admin')->user();
    }

    public function isSuperAdmin(): bool
    {
        return (bool) ($this->currentAdmin()?->is_super_admin ?? false);
    }

    public function requiresStoreScope(): bool
    {
        return $this->currentStoreId() !== null;
    }
}
