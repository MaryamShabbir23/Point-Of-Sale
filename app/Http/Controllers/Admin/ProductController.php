<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use Validator;
use Session;

class ProductController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'inventory');
        Session::put('active_child_tab', 'inventory');

        $storeId = currentStoreId();
        $baseQ   = $storeId ? Product::where('store_id', $storeId) : Product::query();

        $products      = (clone $baseQ)->with('primaryImage')->orderBy('created_at', 'desc')->get();
        $lowStockItems = (clone $baseQ)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->get();
        $lowStockCount = $lowStockItems->count();

        return view('admin.products.index', compact('products', 'lowStockItems', 'lowStockCount'));
    }

    public function create()
    {
        Session::put('active_tab', 'inventory');
        return view('admin.products.add');
    }

    public function store(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $validator = Validator::make($request->all(), [
                'name'                => 'required|string|max:255',
                'barcode'             => 'nullable|string|max:100|unique:products,barcode',
                'price'               => 'required|numeric|min:0',
                'cost_price'          => 'required|numeric|min:0',
                'stock_quantity'      => 'required|integer|min:0',
                'low_stock_threshold' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $product                      = new Product;
            $product->store_id            = currentStoreId() ?? 1;
            $product->name                = $request->name;
            $product->barcode             = $request->barcode ?: Product::generateBarcode();
            $product->price               = $request->price;
            $product->cost_price          = $request->cost_price;
            $product->stock_quantity      = $request->stock_quantity;
            $product->low_stock_threshold = $request->low_stock_threshold;
            $product->is_active           = $request->has('is_active') ? 1 : 0;
            $product->save();

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . $index . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('uploads/products'), $filename);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'uploads/products/' . $filename,
                        'sort_order' => $index,
                        'is_primary' => $index === 0,
                    ]);
                }
            }

            return response()->json([
                'message'  => 'Product saved successfully!',
                'redirect' => 'product/edit/' . $product->id,
            ], 200);
        }
    }

    public function edit($id)
    {
        Session::put('active_tab', 'inventory');
        $product = Product::with('images')->findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request)
    {
        if ($request->isMethod('post') && $request->ajax()) {
            $product = Product::findOrFail($request->id);

            $validator = Validator::make($request->all(), [
                'name'                => 'required|string|max:255',
                'barcode'             => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
                'price'               => 'required|numeric|min:0',
                'cost_price'          => 'required|numeric|min:0',
                'stock_quantity'      => 'required|integer|min:0',
                'low_stock_threshold' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $product->update([
                'name'                => $request->name,
                'barcode'             => $request->barcode ?: $product->barcode,
                'price'               => $request->price,
                'cost_price'          => $request->cost_price,
                'stock_quantity'      => $request->stock_quantity,
                'low_stock_threshold' => $request->low_stock_threshold,
                'is_active'           => $request->has('is_active') ? 1 : 0,
            ]);

            if ($request->hasFile('images')) {
                $existingCount = $product->images()->count();
                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . $index . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('uploads/products'), $filename);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'uploads/products/' . $filename,
                        'sort_order' => $existingCount + $index,
                        'is_primary' => $existingCount === 0 && $index === 0,
                    ]);
                }
            }

            return response()->json([
                'message' => 'Product updated successfully!',
            ], 200);
        }
    }

    public function deleteImage(Request $request)
    {
        if ($request->ajax()) {
            $image = ProductImage::findOrFail($request->id);
            $wasPrimary = $image->is_primary;
            $productId  = $image->product_id;

            if (file_exists(public_path($image->image_path))) {
                unlink(public_path($image->image_path));
            }
            $image->delete();

            if ($wasPrimary) {
                $next = ProductImage::where('product_id', $productId)->orderBy('sort_order')->first();
                if ($next) {
                    $next->update(['is_primary' => true]);
                }
            }

            return response()->json(['message' => 'Image deleted successfully!'], 200);
        }
    }

    public function destroy(Request $request)
    {
        if ($request->ajax()) {
            $product = Product::findOrFail($request->id);
            $product->delete();

            return response()->json([
                'message' => 'Deleted successfully!',
            ], 200);
        }
    }

    public function changeStatus(Request $request)
    {
        if ($request->ajax()) {
            $product           = Product::findOrFail($request->id);
            $product->is_active = !$product->is_active;
            $product->save();

            return response()->json([
                'message' => 'Status updated successfully!',
            ], 200);
        }
    }

    public function generateBarcode(Request $request)
    {
        if ($request->ajax()) {
            return response()->json([
                'barcode' => Product::generateBarcode(),
            ], 200);
        }
    }
}
