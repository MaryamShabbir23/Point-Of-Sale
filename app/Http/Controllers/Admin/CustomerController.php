<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;
use Validator;

class CustomerController extends Controller
{
    public function __construct(private StoreContextService $storeContext) {}

    public function index()
    {
        Session::put('active_tab', 'customers');
        $storeId   = $this->storeContext->currentStoreId();
        $customers = Customer::when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->withCount('sales')
            ->orderBy('name')
            ->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        Session::put('active_tab', 'customers');
        $storeId = $this->storeContext->currentStoreId();
        $stores  = $this->storeContext->isSuperAdmin() && !$storeId
            ? \App\Models\Store::where('is_active', 1)->orderBy('name')->get()
            : collect();

        return view('admin.customers.add', compact('storeId', 'stores'));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $storeId   = (int) ($request->store_id ?? $this->storeContext->currentStoreId() ?? 1);
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:30|unique:customers,phone,NULL,id,store_id,' . $storeId,
            'email'    => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $customer = Customer::create([
            'store_id'     => $storeId,
            'name'         => $request->name,
            'phone'        => $request->phone,
            'email'        => $request->email,
            'address'      => $request->address,
            'credit_limit' => $request->credit_limit ?? 0,
            'is_active'    => $request->has('is_active') ? 1 : 0,
            'sync_status'  => 'pending',
        ]);

        return response()->json([
            'message'  => 'Customer saved successfully!',
            'redirect' => 'customer/edit/' . $customer->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'customers');
        $customer = Customer::find($id);
        if (!$customer) {
            return redirect('admin/customers')->with('error_message', 'Customer not found.');
        }
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $customer  = Customer::findOrFail($request->id);
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30|unique:customers,phone,' . $customer->id . ',id,store_id,' . $customer->store_id,
            'email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $customer->update([
            'name'         => $request->name,
            'phone'        => $request->phone,
            'email'        => $request->email,
            'address'      => $request->address,
            'credit_limit' => $request->credit_limit ?? $customer->credit_limit,
            'is_active'    => $request->has('is_active') ? 1 : 0,
            'sync_status'  => 'pending',
        ]);

        return response()->json(['message' => 'Customer updated successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        Customer::findOrFail($request->id)->delete();
        return response()->json(['message' => 'Customer deleted successfully!']);
    }
}
