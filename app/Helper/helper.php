<?php

use Illuminate\Support\Facades\Session;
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
