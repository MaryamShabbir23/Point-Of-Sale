<?php

use Illuminate\Support\Facades\Session;

/**
 * Returns the store_id to scope queries against.
 * Super admins use the session-selected store (null = all stores).
 * Regular admins are always scoped to their own store.
 */
function currentStoreId(): ?int
{
    $admin = Auth::guard('admin')->user();
    if (!$admin) return null;

    if ($admin->is_super_admin) {
        $id = Session::get('selected_store_id');
        return $id ? (int) $id : null;
    }

    return $admin->store_id ? (int) $admin->store_id : null;
}

function validationErrorsToString($errArray): string
{
    $valArr = [];
    foreach ($errArray->toArray() as $key => $value) {
        $valArr[] = ucfirst(str_replace('_', ' ', $key)) . ': ' . $value[0];
    }
    return implode('<br>', $valArr);
}

function getModulePermission(int $sectionId, string $module_permission = 'read'): bool
{
    $admin = Auth::guard('admin')->user();
    if (!$admin) return false;

    if ($admin->is_super_admin) return true;

    $permission = Session::get('admin_permissions');

    if ($module_permission === 'read') {
        return isset($permission[$sectionId]) && in_array($permission[$sectionId], [1, 2]);
    }

    if ($module_permission === 'write') {
        return isset($permission[$sectionId]) && $permission[$sectionId] == 2;
    }

    return false;
}
