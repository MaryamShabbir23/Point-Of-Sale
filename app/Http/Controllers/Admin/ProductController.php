<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductService;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;

class ProductController extends Controller
{
    public function __construct(
        private ProductService             $productService,
        private ProductRepositoryInterface $productRepository,
        private StoreContextService        $storeContext,
    ) {}

    public function index()
    {
        Session::put('active_tab', 'inventory');
        Session::put('active_child_tab', 'inventory');

        $storeId = $this->storeContext->currentStoreId();

        $products      = $storeId
            ? $this->productRepository->allForStore($storeId)
            : \App\Models\Product::with('primaryImage', 'category')->orderBy('name')->get();

        $lowStockItems = $storeId
            ? $this->productRepository->lowStockForStore($storeId)
            : \App\Models\Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                ->orderBy('stock_quantity')->get();
        $lowStockCount = $lowStockItems->count();

        return view('admin.products.index', compact('products', 'lowStockItems', 'lowStockCount'));
    }

    public function create()
    {
        Session::put('active_tab', 'inventory');
        return view('admin.products.add');
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $storeId = $this->storeContext->currentStoreId() ?? 1;

        $product = $this->productService->create(
            array_merge($request->validated(), [
                'store_id'  => $storeId,
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]),
            $request->file('images', [])
        );

        return response()->json([
            'message'  => 'Product saved successfully!',
            'redirect' => 'product/edit/' . $product->id,
        ]);
    }

    public function edit(int $id)
    {
        Session::put('active_tab', 'inventory');
        $product = Product::with('images')->find($id);
        if (!$product) {
            return redirect('admin/products')->with('error_message', 'Product not found.');
        }
        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request): JsonResponse
    {
        $product = Product::findOrFail($request->input('id'));

        $this->productService->update(
            $product,
            array_merge($request->validated(), [
                'is_active' => $request->has('is_active') ? 1 : 0,
            ]),
            $request->file('images', [])
        );

        return response()->json(['message' => 'Product updated successfully!']);
    }

    public function deleteImage(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $image = ProductImage::findOrFail($request->id);
        $this->productService->deleteImage($image);

        return response()->json(['message' => 'Image deleted successfully!']);
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $product = Product::findOrFail($request->id);
        $this->productService->delete($product);

        return response()->json(['message' => 'Deleted successfully!']);
    }

    public function changeStatus(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $product            = Product::findOrFail($request->id);
        $product->is_active = !$product->is_active;
        $product->save();

        return response()->json(['message' => 'Status updated successfully!']);
    }

    public function generateBarcode(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        return response()->json(['barcode' => Product::generateBarcode()]);
    }
}
