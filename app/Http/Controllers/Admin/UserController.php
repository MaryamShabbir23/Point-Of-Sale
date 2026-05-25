<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Validator;
use Session;
use Auth;

class UserController extends Controller
{
    // Display a list of users
    public function index()
    {
        // Set active tabs in session for UI purposes
        Session::put('active_tab', 'user');
        Session::put('active_child_tab', 'user');
        $moduleId = 5;
        // Retrieve all users from the database
        $users = User::all();
        
        // Return the view with users data
        return view('admin.users.index', ['users' => $users , 'moduleId' => $moduleId]);
    }
    
    // Display the form to create a new user
    public function create()
    {
        return view('admin.users.add');
    }
    
    // Store a newly created user in the database
    public function store(Request $request)
    {
        if($request->isMethod('post') && $request->ajax()){
            $data = $request->all();
            
            // Validate the incoming data
            $validator = Validator::make($request->all(), 
            [
                'firstname' => 'required',
                'lastname' => '',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8|'
            ]);

            // If validation fails, return error response
            if ($validator->fails()){
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            // Create a new user instance
            $user = new User;
            
            // Assign values to user attributes
            $user->firstname = $data['firstname'];
            $user->lastname = $data['lastname'];
            $user->email = $data['email'];
            $user->password = bcrypt($data['password']);
            $user->phone_no = $data['phone_no'];
            $user->role_id = 1; 
            $user->is_active = isset($data['is_active']) ? 1 : 0;

            // Save the user record to the database
            $user->save();
            
            // Return success response with redirect URL
            return response()->json([
                'message' => 'Save successfully!',
                'redirect' => 'user/edit/'.$user->id,
            ], 200);
        }
    }

    // Display the form to edit an existing user
    public function edit($id)
    {
        if (is_null($id) || !($user = User::find($id))) {
            return redirect()->back();
        }
        $user = User::find($id);
        
        // Return the view with user data
        return view('admin.users.edit', compact('user'));
    }
    
    // Update the specified user in the database
    public function update(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $data = $request->all();
            
            // Find the user by ID
            $user = User::find($request->id);
            // Define validation rules
            $validate_array = [
                'firstname' => 'required',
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
            $user->update([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'phone_no' => $request->phone_no,
                // Update other fields as needed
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
            $user = User::findOrFail($id);
    
            // Delete the user record
            $user->delete();
    
            // Return success response
            return response()->json([
                'message' => 'Deleted successfully!'
            ], 200);
        }
    }
    
    // Toggle the status of the specified user (active/inactive)
    public function changeStatus(Request $request)
    {
        if($request->ajax()){
            $id = $request->input('id');
            $user = User::find($id);
            
            // Toggle the is_active attribute
            $user->is_active = !$user->is_active;

            // Save the updated user record
            $user->save();

            // Return success response
            return response()->json([
                'message' => 'Updated successfully!'
            ], 200);
            
        }    
    }
}
