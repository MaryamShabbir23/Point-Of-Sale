<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;
use Validator;

class CategoryController extends Controller
{
    public function __construct(private StoreContextService $storeContext) {}

    public function index()
    {
        Session::put('active_tab', 'categories');
        $storeId    = $this->storeContext->currentStoreId();
        $categories = Category::when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        Session::put('active_tab', 'categories');
        $storeId = $this->storeContext->currentStoreId();
        $stores  = $this->storeContext->isSuperAdmin() && !$storeId
            ? \App\Models\Store::where('is_active', 1)->orderBy('name')->get()
            : collect();

        return view('admin.categories.add', compact('storeId', 'stores'));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'store_id' => 'required|exists:stores,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $storeId  = (int) ($request->store_id ?? $this->storeContext->currentStoreId() ?? 1);
        $category = Category::create([
            'store_id'   => $storeId,
            'name'       => $request->name,
            'is_active'  => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return response()->json([
            'message'  => 'Category saved successfully!',
            'redirect' => 'category/edit/' . $category->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'categories');
        $category = Category::find($id);
        if (!$category) {
            return redirect('admin/categories')->with('error_message', 'Category not found.');
        }
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $category  = Category::findOrFail($request->id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        $category->update([
            'name'       => $request->name,
            'is_active'  => $request->has('is_active') ? 1 : 0,
            'sort_order' => $request->sort_order ?? $category->sort_order,
        ]);

        return response()->json(['message' => 'Category updated successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $category = Category::findOrFail($request->id);

        if ($category->products()->count()) {
            return response()->json(['message' => 'Cannot delete — this category has products assigned to it.'], 400);
        }

        $category->delete();
        return response()->json(['message' => 'Category deleted successfully!']);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $category            = Category::findOrFail($request->id);
        $category->is_active = !$category->is_active;
        $category->save();

        return response()->json(['message' => 'Status updated successfully!']);
    }
}
