<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class AdminPermission extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $timestamps = false; 

    
    const SECTION_DASHBOARD = 1;
    const SECTION_ADMINS = 2;
    const SECTION_SETTINGS = 3;
    const SECTION_UPDATE_ADMIN_PASSWORD = 4;
    const SECTION_UPDATE_ADMIN_DETAIL = 5;
    const SECTION_ROLES = 6;
    const SECTION_PRODUCTS = 7;
    const SECTION_POS      = 8;
    const SECTION_ORDERS   = 9;


    const PRIVILEGE_NONE = 0;
    const PRIVILEGE_READ = 1;
    const PRIVILEGE_WRITE = 2;

    private static $instance = null;
    private $loadedPermissions = [];



    public static function getPermissions(): array
    {
        $arr = [
            static::PRIVILEGE_NONE => 'None',
            static::PRIVILEGE_READ => 'Read Only',
            static::PRIVILEGE_WRITE => 'Read and Write'
        ];
        return $arr;
    }



    public static function getPermissionModules(): array
   
    {
        $arr = [
            static::SECTION_DASHBOARD => 'DASHBOARD',
            static::SECTION_ADMINS => 'ADMINS',
            static::SECTION_SETTINGS => 'SETTINGS',
            static::SECTION_UPDATE_ADMIN_PASSWORD => 'UPDATE ADMIN PASSWORD',
            static::SECTION_UPDATE_ADMIN_DETAIL =>'UPDATE ADMIN DETAIL',
            static::SECTION_ROLES     => 'ROLES',
            static::SECTION_PRODUCTS  => 'PRODUCTS',
            static::SECTION_POS       => 'POS',
            static::SECTION_ORDERS    => 'ORDERS',
        ];
      
        return $arr;
    }
  
   
    public function getAdminPermissions($adminId)
    {
       
        $permissions = AdminPermission::where('admin_id', $adminId)
        ->pluck('admin_value', 'section_id')
        ->toArray();
        // Store permissions in session
        Session::put('admin_permissions', $permissions);

        return $permissions;
       
    }
}
