<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DeviceFingerprintService;
use App\Services\StoreContextService;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\AdminPermission;
use App\Models\Product;
use App\Models\Roles;
use App\Models\Sale;
use App\Models\Store;
use Carbon\Carbon;
use Auth;
use Validator;
use Hash;
use Session;

class AdminController extends Controller
{
    public function __construct(
        private DeviceFingerprintService $fingerprint,
        private StoreContextService      $storeContext,
    ) {}
    public function dashboard(){
        Session::put('active_tab', 'dashboard');
        Session::put('active_child_tab', 'dashboard');

        $today   = Carbon::today();
        $storeId = $this->storeContext->currentStoreId();

        $productQ = $storeId ? Product::where('store_id', $storeId) : Product::query();
        $saleQ    = $storeId ? Sale::where('store_id', $storeId)    : Sale::query();

        $totalProducts    = $productQ->count();
        $lowStockProducts = (clone $productQ)
                                ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                                ->orderBy('stock_quantity')
                                ->get();

        $totalSales   = (clone $saleQ)->count();
        $totalRevenue = (clone $saleQ)->sum('total');
        $todaySales   = (clone $saleQ)->whereDate('created_at', $today)->count();
        $todayRevenue = (clone $saleQ)->whereDate('created_at', $today)->sum('total');

        $recentSales = (clone $saleQ)->with('cashier')
                           ->withCount('items')
                           ->whereDate('created_at', $today)
                           ->latest()
                           ->limit(10)
                           ->get();

        // Last 7 days sales chart data
        $weeklySales = collect(range(6, 0))->map(function ($daysAgo) use ($storeId) {
            $date = Carbon::today()->subDays($daysAgo);
            $q    = $storeId ? Sale::where('store_id', $storeId) : Sale::query();
            return [
                'label'   => $date->format('D d'),
                'revenue' => (float) (clone $q)->whereDate('created_at', $date)->sum('total'),
                'count'   => (clone $q)->whereDate('created_at', $date)->count(),
            ];
        });

        return view('admin.dashboard.dashboard', compact(
            'totalProducts', 'lowStockProducts',
            'totalSales', 'totalRevenue',
            'todaySales', 'todayRevenue',
            'recentSales', 'weeklySales'
        ));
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

                // Block if admin's store is inactive (super admin has no store restriction)
                if (!$admin->is_super_admin && $admin->store_id) {
                    $store = \App\Models\Store::find($admin->store_id);
                    if (!$store || !$store->is_active) {
                        Auth::guard('admin')->logout();
                        return redirect()->back()->with("error_message", "Your store is inactive. Please contact the administrator.");
                    }
                }

                $deviceId = $this->fingerprint->generate($request);

                // Check device restriction
                if ($admin->current_device_id && !$this->fingerprint->matches($admin->current_device_id, $request)) {
                    Auth::guard('admin')->logout();
                    return redirect()->back()->with("error_message", "You are already logged in on another device.");
                } else {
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
        $storeId  = currentStoreId();
        $admins   = $storeId
            ? Admin::where('store_id', $storeId)->get()
            : Admin::all();
        
        // Return the view with users data
        return view('admin.manage-admin.index', ['admins' => $admins , 'moduleId' => $moduleId]);
    }
    
    // Display the form to create a new user
    public function create()
    {
        $roles  = Roles::where('is_active', 1)->get();
        $stores = Store::where('is_active', 1)->orderBy('name')->get();
        return view('admin.manage-admin.add')->with(compact('roles', 'stores'));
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
                'email' => 'required|email|unique:admins,email',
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
    
            $admin           = new Admin;
            $admin->name     = $data['name'];
            $admin->email    = $data['email'];
            $admin->password = bcrypt($data['password']);
            $admin->mobile   = $data['mobile'];
            $admin->roles_id = $data['roles_id'];
            $admin->store_id = !empty($data['store_id']) ? $data['store_id'] : null;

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
    

    public function edit($id)
    {
        $admin = Admin::find($id);
        if (!$admin) {
            return redirect('admin/manage-admin')->with('error_message', 'Admin not found.');
        }
        $roles = Roles::where('is_active', 1)->get();
        return view('admin.manage-admin.edit', compact('admin', 'roles'));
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
