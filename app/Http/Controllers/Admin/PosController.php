<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Auth;
use Session;
use Validator;

class PosController extends Controller
{
    public function index()
    {
        Session::put('active_tab', 'pos');
        Session::put('active_child_tab', 'pos');
        return view('admin.pos.index');
    }

    public function findProduct(Request $request)
    {
        if ($request->ajax()) {
            $query = trim($request->input('query', ''));

            if ($query === '') {
                return response()->json(['message' => 'Please enter a barcode or product name.'], 400);
            }

            $storeId = currentStoreId();
            $baseQ   = $storeId ? Product::where('store_id', $storeId)->where('is_active', 1)
                                : Product::where('is_active', 1);

            // Exact barcode match takes priority
            $product = (clone $baseQ)->where('barcode', $query)->first();

            // Fall back to name search
            if (!$product) {
                $product = (clone $baseQ)->where('name', 'like', '%' . $query . '%')->first();
            }

            if (!$product) {
                return response()->json(['message' => 'Product not found.'], 404);
            }

            if ($product->stock_quantity <= 0) {
                return response()->json(['message' => '"' . $product->name . '" is out of stock.'], 400);
            }

            return response()->json([
                'id'             => $product->id,
                'name'           => $product->name,
                'barcode'        => $product->barcode,
                'price'          => (float) $product->price,
                'stock_quantity' => $product->stock_quantity,
            ], 200);
        }
    }

    public function autocomplete(Request $request)
    {
        $query = trim($request->input('query', ''));

        if (strlen($query) < 1) {
            return response()->json([]);
        }

        $storeId  = currentStoreId();
        $products = Product::where('is_active', 1)
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->where(function ($q) use ($query) {
                $q->where('barcode', $query)
                  ->orWhere('name', 'like', '%' . $query . '%');
            })
            ->orderByRaw('CASE WHEN barcode = ? THEN 0 ELSE 1 END', [$query])
            ->limit(10)
            ->get(['id', 'name', 'barcode', 'price', 'stock_quantity']);

        return response()->json($products);
    }

    public function checkout(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $validator = Validator::make($data, [
                'items'                   => 'required|array|min:1',
                'items.*.product_id'      => 'required|integer|exists:products,id',
                'items.*.quantity'        => 'required|integer|min:1',
                'cash_tendered'           => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => validationErrorsToString($validator->errors()),
                ], 400);
            }

            $items        = $data['items'];
            $cashTendered = (float) $data['cash_tendered'];
            $subtotal     = 0;

            // Pre-validate stock for all items before touching the DB
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if ($product->stock_quantity < $item['quantity']) {
                    return response()->json([
                        'message' => 'Insufficient stock for "' . $product->name . '". Available: ' . $product->stock_quantity,
                    ], 400);
                }
                $subtotal += $product->price * $item['quantity'];
            }

            $total  = round($subtotal, 2);
            $change = round($cashTendered - $total, 2);

            if ($cashTendered < $total) {
                return response()->json([
                    'message' => 'Cash tendered ($' . number_format($cashTendered, 2) . ') is less than total ($' . number_format($total, 2) . ').',
                ], 400);
            }

            $storeId = currentStoreId() ?? Auth::guard('admin')->user()->store_id ?? 1;

            $saleId = DB::transaction(function () use ($items, $subtotal, $total, $cashTendered, $change, $storeId) {
                $sale = Sale::create([
                    'store_id'       => $storeId,
                    'cashier_id'     => Auth::guard('admin')->id(),
                    'subtotal'       => $subtotal,
                    'tax'            => 0,
                    'total'          => $total,
                    'payment_method' => 'cash',
                    'cash_tendered'  => $cashTendered,
                    'change_amount'  => $change,
                ]);

                foreach ($items as $item) {
                    $product = Product::find($item['product_id']);

                    SaleItem::create([
                        'sale_id'      => $sale->id,
                        'product_id'   => $product->id,
                        'product_name' => $product->name,
                        'barcode'      => $product->barcode,
                        'quantity'     => $item['quantity'],
                        'unit_price'   => $product->price,
                        'cost_price'   => $product->cost_price,
                        'subtotal'     => round($product->price * $item['quantity'], 2),
                    ]);

                    // Deduct stock
                    $product->decrement('stock_quantity', $item['quantity']);
                }

                return $sale->id;
            });

            return response()->json([
                'message' => 'Sale completed successfully!',
                'sale_id' => $saleId,
                'change'  => $change,
            ], 200);
        }
    }

    public function receipt($id)
    {
        $sale = Sale::with(['items', 'cashier'])->findOrFail($id);
        return view('admin.pos.receipt', compact('sale'));
    }
}
