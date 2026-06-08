<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxSetting;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;
use Validator;

class TaxSettingController extends Controller
{
    public function __construct(private StoreContextService $storeContext) {}

    public function index()
    {
        Session::put('active_tab', 'setting');
        Session::put('active_child_tab', 'tax-settings');

        $storeId     = $this->storeContext->currentStoreId();
        $showStore   = $this->storeContext->isSuperAdmin() && !$storeId;

        $taxSettings = TaxSetting::with('store')
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->orderBy('store_id')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('admin.tax-settings.index', compact('taxSettings', 'showStore'));
    }

    public function create()
    {
        Session::put('active_tab', 'setting');
        $storeId = $this->storeContext->currentStoreId();
        $stores  = $this->storeContext->isSuperAdmin() && !$storeId
            ? \App\Models\Store::where('is_active', 1)->orderBy('name')->get()
            : collect();

        return view('admin.tax-settings.add', compact('storeId', 'stores'));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $storeId   = (int) ($request->store_id ?? $this->storeContext->currentStoreId() ?? 1);
        $validator = Validator::make($request->all(), [
            'store_id' => 'required|exists:stores,id',
            'name'     => 'required|string|max:100',
            'rate'     => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $isDefault = $request->has('is_default');

        // If setting as default, unset any existing default for this store
        if ($isDefault) {
            TaxSetting::where('store_id', $storeId)->update(['is_default' => false]);
        }

        $tax = TaxSetting::create([
            'store_id'     => $storeId,
            'name'         => $request->name,
            'rate'         => $request->rate,
            'is_inclusive' => $request->has('is_inclusive') ? 1 : 0,
            'is_default'   => $isDefault ? 1 : 0,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ]);

        return response()->json([
            'message'  => 'Tax setting saved successfully!',
            'redirect' => 'tax-settings/edit/' . $tax->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'setting');
        $tax = TaxSetting::find($id);
        if (!$tax) {
            return redirect('admin/tax-settings')->with('error_message', 'Tax setting not found.');
        }
        return view('admin.tax-settings.edit', compact('tax'));
    }

    public function update(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $tax = TaxSetting::find($request->id);
        if (!$tax) {
            return response()->json(['message' => 'Tax setting not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $isDefault = $request->has('is_default');

        if ($isDefault) {
            TaxSetting::where('store_id', $tax->store_id)
                ->where('id', '!=', $tax->id)
                ->update(['is_default' => false]);
        }

        $tax->update([
            'name'         => $request->name,
            'rate'         => $request->rate,
            'is_inclusive' => $request->has('is_inclusive') ? 1 : 0,
            'is_default'   => $isDefault ? 1 : 0,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ]);

        return response()->json(['message' => 'Tax setting updated successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $tax = TaxSetting::find($request->id);
        if (!$tax) {
            return response()->json(['message' => 'Tax setting not found.'], 404);
        }

        if ($tax->is_default) {
            return response()->json(['message' => 'Cannot delete the default tax. Set another tax as default first.'], 400);
        }

        $tax->delete();
        return response()->json(['message' => 'Tax setting deleted successfully!']);
    }

    public function setDefault(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $tax = TaxSetting::find($request->id);
        if (!$tax) {
            return response()->json(['message' => 'Tax setting not found.'], 404);
        }

        TaxSetting::where('store_id', $tax->store_id)->update(['is_default' => false]);
        $tax->update(['is_default' => true, 'is_active' => true]);

        return response()->json(['message' => '"' . $tax->name . '" set as default tax.']);
    }
}
