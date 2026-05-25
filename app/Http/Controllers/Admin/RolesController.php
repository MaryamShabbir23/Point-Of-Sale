<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\Roles;
use App\Models\RolesTranslation;
use Validator;
use Session;

class RolesController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'roles');
        Session::put('active_child_tab', 'roles');
        $moduleId = 6;
        $roles = Roles::all();
        return view('admin.roles.index')->with(compact('moduleId','roles'));
    }
    public function create()
    {
        return view('admin.roles.add');
    }

    public function store(Request $request)
    {
       
        if($request->isMethod('POST') && $request->ajax()){
            $data = $request->all();
            $validator = Validator::make($request->all(), 
            [
                'title' => 'required',
                'description' => 'required',
                
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

    $roles = new Roles;
    $roles->is_active = isset($request->is_active) ? 1 : 0;
    $roles->title = $data['title'];
    $roles->description = $data['description'];
    $roles->save();
    return response()->json([
        'message' => 'Save successfully!',
        'redirect' => 'roles/edit/'.$roles->id,
    ], 200);
        }
    }

    public function edit($roles_id)
    {
        if (is_null($roles_id) || !($roles = Roles::find($roles_id))) {
            return redirect()->back();
        }
        $roles = Roles::find($roles_id);
        return view('admin.roles.edit')->with(compact('roles'));
    }

    public function changeStatus(Request $request)
    {
        if($request->ajax()){
            $id = $request->input('id');
            $data = Roles::find($id);
            $data->is_active = !$data->is_active;

            $data->save();

            return response()->json([
                'message' => 'Updated successfully!'
            ], 200);
            
        }    
    }

    public function update(Request $request)
    {
        if($request->isMethod('post') && $request->ajax()){
            $data = $request->all();
            $roles = Roles::find($data['roles_id']);
            $validate_array = [
                'title' => 'required',
                'description' => 'required'
            ];
            $roles->is_active = isset($data['is_active']) ? 1 : 0;
            $validator = Validator::make($request->all(),$validate_array);

            if ($validator->fails()){
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }
            $roles->updated_at = date('Y-m-d H:i:s'); 
            $roles->title = $data['title'];
            $roles->description = $data['description'];
            $roles->save();

            return response()->json([
                'message' => 'Updated successfully!'
            ], 200);
            
        }
    }

    public function destroy(Request $request)
    {
        if($request->ajax()){
            $id = $request->input('id');
            $roles = Roles::findOrfail($id);
            $roles->delete();
            return response()->json([
                'message' => 'Deleted successfully!'
            ], 200);
        }   
    }
}
