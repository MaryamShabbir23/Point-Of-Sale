<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Session;
use Validator;

class StoreController extends Controller
{
    public function index()
    {
        if (auth()->guard('admin')->id() != 1) {
            abort(403);
        }

        Session::put('active_tab', 'stores');

        $stores = Store::withCount(['admins', 'products', 'sales'])->orderBy('id')->get();

        return view('admin.stores.index', compact('stores'));
    }

    public function create()
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        Session::put('active_tab', 'stores');
        return view('admin.stores.add');
    }

    public function store(Request $request)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        if ($request->isMethod('post') && $request->ajax()) {
            $validator = Validator::make($request->all(), [
                'name'    => 'required|string|max:255',
                'address' => 'nullable|string|max:500',
                'phone'   => 'nullable|string|max:30',
                'email'   => 'nullable|email|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $store = Store::create([
                'name'      => $request->name,
                'address'   => $request->address,
                'phone'     => $request->phone,
                'email'     => $request->email,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);

            return response()->json([
                'message'  => 'Store created successfully!',
                'redirect' => 'stores/edit/' . $store->id,
            ], 200);
        }
    }

    public function edit($id)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        Session::put('active_tab', 'stores');
        $store = Store::findOrFail($id);

        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        if ($request->isMethod('post') && $request->ajax()) {
            $store = Store::findOrFail($request->id);

            $validator = Validator::make($request->all(), [
                'name'    => 'required|string|max:255',
                'address' => 'nullable|string|max:500',
                'phone'   => 'nullable|string|max:30',
                'email'   => 'nullable|email|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $store->update([
                'name'      => $request->name,
                'address'   => $request->address,
                'phone'     => $request->phone,
                'email'     => $request->email,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]);

            // Update session name if this is the currently selected store
            if (Session::get('selected_store_id') == $store->id) {
                Session::put('selected_store_name', $store->name);
            }

            return response()->json(['message' => 'Store updated successfully!'], 200);
        }
    }

    public function destroy(Request $request)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        if ($request->ajax()) {
            $store = Store::findOrFail($request->id);

            if ($store->id == 1) {
                return response()->json(['message' => 'The Main Store cannot be deleted.'], 400);
            }

            $store->delete();

            if (Session::get('selected_store_id') == $store->id) {
                Session::forget('selected_store_id');
                Session::forget('selected_store_name');
            }

            return response()->json(['message' => 'Store deleted successfully!'], 200);
        }
    }

    public function changeStatus(Request $request)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        if ($request->ajax()) {
            $store = Store::findOrFail($request->id);
            $store->is_active = !$store->is_active;
            $store->save();

            // If the store was just deactivated and super admin currently has it selected, clear it
            if (!$store->is_active && Session::get('selected_store_id') == $store->id) {
                Session::forget('selected_store_id');
                Session::forget('selected_store_name');
            }

            return response()->json(['message' => 'Status updated successfully!'], 200);
        }
    }

    public function switchStore($storeId)
    {
        if (auth()->guard('admin')->id() != 1) abort(403);

        if ((int) $storeId === 0) {
            Session::forget('selected_store_id');
            Session::forget('selected_store_name');
        } else {
            $store = Store::findOrFail($storeId);
            if (!$store->is_active) {
                return redirect()->back()->with('error_message', 'That store is inactive and cannot be selected.');
            }
            Session::put('selected_store_id', $store->id);
            Session::put('selected_store_name', $store->name);
        }

        return redirect(url('admin/dashboard'));
    }
}
