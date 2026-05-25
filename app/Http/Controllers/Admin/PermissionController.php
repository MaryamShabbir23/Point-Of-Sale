<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminPermission;
use App\Models\Admin;

class PermissionController extends Controller
{
    public function index($id)
    {
        $modules = AdminPermission::getPermissionModules();
        $permissionsType = AdminPermission::getPermissions();
        $adminPermissions = AdminPermission::where('admin_id',$id)->get()->toArray();
        $adminPermissions = array_column($adminPermissions,'admin_value','section_id');
       

        $admin = Admin::find($id);
        return view('admin.permissions.index', compact('modules' , 'permissionsType' ,'admin','adminPermissions'));
    }

    public function updatePermissions(Request $request)
    {
        
        $sectionId = $request->input('section_id');
        $adminId = $request->input('admin_id');
        $permissionType = $request->input('permission_type');
    
        // Find the admission permission record where section_id and admin_id match
        $module = AdminPermission::where('section_id', $sectionId)
                                      ->where('admin_id', $adminId)
                                      ->first();
    

                                      if ($module) {
                                        // If the permission record exists, update it
                                        $module->admin_value = $permissionType;
                                        $module->save();
                                    } else {
                                        // If the permission record does not exist, create a new one
                                        AdminPermission::create([
                                            'section_id' => $sectionId,
                                            'admin_id' => $adminId,
                                            'admin_value' => $permissionType,
                                        ]);
                                    }
                                
        return response()->json(['message' => 'Permissions updated successfully']);
    }
}
