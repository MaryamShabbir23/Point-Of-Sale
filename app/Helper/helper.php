<?php

use Illuminate\Support\Facades\Session;

/**
 * Returns the store_id to scope queries against.
 * Super admin (id=1) uses the session-selected store (null = all stores).
 * Regular admins are always scoped to their own store.
 */
function currentStoreId(): ?int
{
    if (Auth::guard('admin')->id() == 1) {
        $id = Session::get('selected_store_id');
        return $id ? (int) $id : null;
    }
    $storeId = Auth::guard('admin')->user()->store_id ?? null;
    return $storeId ? (int) $storeId : null;
}

function validationErrorsToString($errArray) {
    $valArr = array();
    foreach ($errArray->toArray() as $key => $value) { 
        $errStr = ucfirst(str_replace('_',' ',$key)).': '.$value[0];
        array_push($valArr, $errStr);
    }
    if(!empty($valArr)){
        $errStrFinal = implode('<br>', $valArr);
    }
    return $errStrFinal;
}

function getModulePermission($sectionId,$module_permission = 'read')
{
    $isAdminSuperAdmin = (Auth::guard('admin')->id() == 1);

   
    // If super admin, return true for all modules
    if ($isAdminSuperAdmin) {
        return true;
    }

    $permission = Session::get('admin_permissions');

    if ($module_permission == 'read') {
       
        if (isset($permission[$sectionId]) && ($permission[$sectionId] == 1 || $permission[$sectionId] == 2)) {
           
          return true;
        }
    }
    if($module_permission == 'write'){
      
        if(isset($permission[$sectionId]) && $permission[$sectionId] == 2){
           
            return true;
        }
    }
    return false;
}
