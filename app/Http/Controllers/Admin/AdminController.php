<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\AdminPermission;
use App\Models\Product;
use App\Models\Roles;
use App\Models\Transaction;
use App\Models\User;
use App\Models\RolesTranslation;
use Carbon\Carbon;
use Auth;
use Validator;
use Hash;
use Session;

class AdminController extends Controller
{
    public function dashboard(){
        Session::put('active_tab', 'dashboard');
        Session::put('active_child_tab', 'dashboard');

        $totalProducts  = Product::count();
        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                                   ->orderBy('stock_quantity')
                                   ->get();

        return view('admin.dashboard.dashboard', compact('totalProducts', 'lowStockProducts'));
    }

    public function login(Request $request){
        if($request->isMethod('post')){
            $data = $request->all();

            $rules = [
                'email' => 'required|email|max:255',
                'password' => 'required|max:30'

            ];

            $customMessages = [
                'email.required' => 'Email is required',
                'email.email' => 'Valid email is required',
                'password' => 'Password is required'
            ];

            $this->validate($request,$rules,$customMessages);
            $admin = \App\Models\Admin::where('email', $data['email'])->first();

            if(Auth::guard('admin')->attempt(['email' => $data['email'],'password' => $data['password']])){
                $admin = Auth::guard('admin')->user();
                $deviceId = sha1($request->userAgent() . $request->ip());
            
                // Check device restriction
                if ($admin->current_device_id && $admin->current_device_id !== $deviceId) {
                    Auth::guard('admin')->logout();
                    return redirect()->back()->with("error_message", "You are already logged in on another device.");
                } else {
                    // Set current device ID
                    $admin->current_device_id = $deviceId;
                    $admin->save();
                }
            
                // Fetch admin permissions
               (new \App\Models\AdminPermission())->getAdminPermissions($admin->id);
                
                return redirect('admin/dashboard');
            }else{
                return redirect()->back()->with("error_message", "Invalid Email or Password!");
            }
        }
        return view('admin.dashboard.login');
    }
    
    public function logout(){
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            $admin->current_device_id = null;
            $admin->save();
        }
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }

    public function updatePassword(Request $request){
        Session::put('active_tab', 'setting');
        Session::put('active_child_tab', 'update-password');
        if($request->isMethod('post') && $request->ajax()){
            $data = $request->all();
            $validator = Validator::make($request->all(), 
            [
                'current_password' => 'required',
                'new_password' => 'required',
                'confirm_new_password' => 'required'

            ]);

            if ($validator->fails()){
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }
            if(Hash::check($data['current_password'],Auth::guard('admin')->user()->password)){
                if($data['new_password'] == $data['confirm_new_password']){
                    Admin::where('id',Auth::guard('admin')->user()->id)->update(['password' => bcrypt($data['new_password'])]);
                    return response()->json([
                        'message' => 'Updated successfully!',
                    ], 200);
                }else{
                    return response()->json([
                        'message' => 'New password does not match with confirm password!',
                    ], 400);             
                }
            }else{
                return response()->json([
                    'message' => 'Your current password is incorrect!',
                ], 400); 
            }
        }
        return view('admin.dashboard.update-password');
    }

    public function checkCurrentPassword(Request $request){
        $data = $request->all();
        if(!Hash::check($data['current_password'],Auth::guard('admin')->user()->password)){
            return response()->json([
                'message' => 'Current password is incorrect',
            ], 400);
        }

    }

    public function updateAdminDetails(Request $request){
        Session::put('active_tab', 'setting');
        Session::put('active_child_tab', 'update-admin-detail');
        if($request->isMethod('post') && $request->ajax()){
            $data = $request->all();

            $validator = Validator::make($request->all(), 
            [
                'name' => 'required',
                'mobile' => 'required|numeric'
            ]);

            if ($validator->fails()){
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }
            Admin::where('id',Auth::guard('admin')->user()->id)->update(['name' => $data['name'],'mobile' => $data['mobile']]);
            return response()->json([
                'message' => 'Updated successfully!',
            ], 200);
        }
        return view('admin.dashboard.update-admin-details');
    }
    public function index()
    {
        // Set active tabs in session for UI purposes
        Session::put('active_tab', 'admin');
        Session::put('active_child_tab', 'admin');
        $moduleId = 2;
        // Retrieve all users from the database
        $admins = Admin::all();
        
        // Return the view with users data
        return view('admin.manage-admin.index', ['admins' => $admins , 'moduleId' => $moduleId]);
    }
    
    // Display the form to create a new user
    public function create()
    {
        $roles = Roles::where('is_active',1)->get();
        return view('admin.manage-admin.add')->with(compact('roles'));
    
    }
    
    // Store a newly created user in the database
    public function store(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $data = $request->all();
            
            // Validate the incoming data
            $validator = Validator::make($request->all(), 
            [
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'password' => 'required',
                'mobile' => 'required|numeric',
                'roles_id' => 'required|exists:roles,id', // Ensure role_id is valid
            ]);
    
            // If validation fails, return error response
            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }
    
            // Create a new user instance
            $admin = new Admin;
            
            // Assign values to user attributes
            $admin->name = $data['name'];
            $admin->email = $data['email'];
            $admin->password = bcrypt($data['password']);
            $admin->mobile = $data['mobile'];
            $admin->roles_id = $data['roles_id']; // Store the role_id
    
            // Save the user record to the database
            $admin->save();
    
            // Create permissions for the new admin
            $modules = AdminPermission::getPermissionModules();
            $permissionArray = []; // Initialize the array
    
            foreach ($modules as $key => $module) {
                // Create admin permission entry
                $permissionArray[] = [
                    'section_id' => $key,
                    'admin_id' => $admin->id,
                    'admin_value' => '1', // Adjust as per your requirements
                ];
            }
    
            AdminPermission::insert($permissionArray);
            
            return response()->json([
                'message' => 'Save successfully!',
                'redirect' => 'manage-admin/edit/' . $admin->id,
            ], 200);
        }
    }
    

    // Display the form to edit an existing user
    public function edit($id)
    {
        // Find the user by ID
        $admin = Admin::find($id);
        $roles = Roles::where('is_active',1)->get();
        // Return the view with user data
        return view('admin.manage-admin.edit', compact('admin' , 'roles'));
    }
    
    // Update the specified user in the database
    public function update(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $data = $request->all();
            
            // Find the user by ID
            $admin = Admin::find($request->id);
    
            // Define validation rules
            $validate_array = [
                'name' => 'required',
                'roles_id' => 'required|exists:roles,id', 
                // Add validation rules for other fields as needed
            ];
    
            // Validate the incoming data
            $validator = Validator::make($data, $validate_array);
    
            // If validation fails, return error response
            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()->first(), // Get the first error message
                ], 400);
            }
    
            // Update user attributes
            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'roles_id' => $request->roles_id,
            ]);
    
            // Return success response
            return response()->json([
                'message' => 'Updated successfully!'
            ], 200);
        }
    }

    // Delete the specified user from the database
    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->input('id');
            
            // Find the user by ID
            $admin = Admin::findOrFail($id);
    
            // Delete the user record
            $admin->delete();
    
            // Return success response
            return response()->json([
                'message' => 'Deleted successfully!'
            ], 200);
        }
    }
}
