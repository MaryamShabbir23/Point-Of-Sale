<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;
use Validator;

class SupplierController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'suppliers');
        $suppliers = Supplier::withCount('purchases')->orderBy('name')->get();
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        Session::put('active_tab', 'suppliers');
        return view('admin.suppliers.add');
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $supplier = Supplier::create([
            'name'           => $request->name,
            'contact_person' => $request->contact_person,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'address'        => $request->address,
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ]);

        return response()->json([
            'message'  => 'Supplier saved successfully!',
            'redirect' => 'supplier/edit/' . $supplier->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'suppliers');
        $supplier = Supplier::find($id);
        if (!$supplier) {
            return redirect('admin/suppliers')->with('error_message', 'Supplier not found.');
        }
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $supplier  = Supplier::findOrFail($request->id);
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $supplier->update([
            'name'           => $request->name,
            'contact_person' => $request->contact_person,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'address'        => $request->address,
            'is_active'      => $request->has('is_active') ? 1 : 0,
        ]);

        return response()->json(['message' => 'Supplier updated successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        Supplier::findOrFail($request->id)->delete();
        return response()->json(['message' => 'Supplier deleted successfully!']);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $supplier            = Supplier::findOrFail($request->id);
        $supplier->is_active = !$supplier->is_active;
        $supplier->save();

        return response()->json(['message' => 'Status updated successfully!']);
    }
}
