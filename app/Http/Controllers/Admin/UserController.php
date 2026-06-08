<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Validator;
use Session;

class UserController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'user');
        Session::put('active_child_tab', 'user');
        $moduleId = 5;
        $users = User::all();
        return view('admin.users.index', ['users' => $users, 'moduleId' => $moduleId]);
    }

    public function create()
    {
        return view('admin.users.add');
    }

    public function store(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $validator = Validator::make($request->all(), [
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
            ]);

            return response()->json([
                'message'  => 'User saved successfully!',
                'redirect' => 'user/edit/' . $user->id,
            ], 200);
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $user = User::findOrFail($request->id);

            $validator = Validator::make($request->all(), [
                'name'  => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            return response()->json(['message' => 'User updated successfully!'], 200);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            User::findOrFail($request->id)->delete();
            return response()->json(['message' => 'User deleted successfully!'], 200);
        }
    }

    public function changeStatus(Request $request)
    {
        if ($request->ajax()) {
            $user = User::findOrFail($request->id);
            $user->email_verified_at = $user->email_verified_at ? null : now();
            $user->save();
            return response()->json(['message' => 'Status updated successfully!'], 200);
        }
    }
}
