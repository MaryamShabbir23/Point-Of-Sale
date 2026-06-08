<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminPermission extends Model
{
    protected $guarded = [];

    const SECTION_DASHBOARD             = 1;
    const SECTION_ADMINS                = 2;
    const SECTION_SETTINGS              = 3;
    const SECTION_UPDATE_ADMIN_PASSWORD = 4;
    const SECTION_UPDATE_ADMIN_DETAIL   = 5;
    const SECTION_ROLES                 = 6;
    const SECTION_PRODUCTS              = 7;
    const SECTION_POS                   = 8;
    const SECTION_ORDERS                = 9;
    // const SECTION_CATEGORIES            = 10;
    // const SECTION_CUSTOMERS             = 11;
    const SECTION_SUPPLIERS             = 12;
    const SECTION_PURCHASES             = 13;
    const SECTION_EXPENSES              = 14;
    const SECTION_LICENSE               = 15;

    const PRIVILEGE_NONE  = 0;
    const PRIVILEGE_READ  = 1;
    const PRIVILEGE_WRITE = 2;

    public static function getPermissions(): array
    {
        return [
            static::PRIVILEGE_NONE  => 'None',
            static::PRIVILEGE_READ  => 'Read Only',
            static::PRIVILEGE_WRITE => 'Read and Write',
        ];
    }

    public static function getPermissionModules(): array
    {
        return [
            static::SECTION_DASHBOARD             => 'DASHBOARD',
            static::SECTION_ADMINS                => 'ADMINS',
            static::SECTION_SETTINGS              => 'SETTINGS',
            static::SECTION_UPDATE_ADMIN_PASSWORD => 'UPDATE ADMIN PASSWORD',
            static::SECTION_UPDATE_ADMIN_DETAIL   => 'UPDATE ADMIN DETAIL',
            static::SECTION_ROLES                 => 'ROLES',
            static::SECTION_PRODUCTS              => 'PRODUCTS',
            static::SECTION_POS                   => 'POS',
            static::SECTION_ORDERS                => 'ORDERS',
            // static::SECTION_CATEGORIES            => 'CATEGORIES',
            // static::SECTION_CUSTOMERS             => 'CUSTOMERS',
            static::SECTION_SUPPLIERS             => 'SUPPLIERS',
            static::SECTION_PURCHASES             => 'PURCHASES',
            static::SECTION_EXPENSES              => 'EXPENSES',
            static::SECTION_LICENSE               => 'LICENSE',
        ];
    }

    public function getAdminPermissions(int $adminId): array
    {
        $permissions = AdminPermission::where('admin_id', $adminId)
            ->pluck('admin_value', 'section_id')
            ->toArray();

        Session::put('admin_permissions', $permissions);
        return $permissions;
    }
}
