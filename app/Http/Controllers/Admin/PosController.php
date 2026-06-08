<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CheckoutRequest;
use App\Models\Sale;
use App\Models\TaxSetting;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\SaleService;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Session;

class PosController extends Controller
{
    public function __construct(
        private SaleService                $saleService,
        private ProductRepositoryInterface $productRepository,
        private StoreContextService        $storeContext,
    ) {}

    public function index()
    {
        Session::put('active_tab', 'pos');
        Session::put('active_child_tab', 'pos');

        $storeId    = $this->storeContext->currentStoreId();
        $taxSetting = $storeId
            ? TaxSetting::where('store_id', $storeId)->where('is_default', true)->where('is_active', true)->first()
            : null;

        $taxRate      = $taxSetting ? (float) $taxSetting->rate : 0.0;
        $taxName      = $taxSetting ? $taxSetting->name : 'No Tax';
        $taxInclusive = $taxSetting ? (bool) $taxSetting->is_inclusive : false;

        return view('admin.pos.index', compact('taxRate', 'taxName', 'taxInclusive'));
    }

    public function findProduct(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $query = trim($request->input('query', ''));
        if ($query === '') {
            return response()->json(['message' => 'Please enter a barcode or product name.'], 400);
        }

        $storeId = $this->storeContext->currentStoreId();
        $product = $this->productRepository->findByBarcode($query, $storeId);

        if (!$product) {
            $results = $this->productRepository->search($query, $storeId, 1);
            $product = $results->first();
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
        ]);
    }

    public function autocomplete(Request $request): JsonResponse
    {
        $query = trim($request->input('query', ''));
        if (strlen($query) < 1) return response()->json([]);

        $storeId  = $this->storeContext->currentStoreId();
        $products = $this->productRepository->search($query, $storeId, 10);

        return response()->json($products);
    }

    public function checkout(CheckoutRequest $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $storeId = $this->storeContext->currentStoreId()
            ?? $this->storeContext->currentAdmin()?->store_id
            ?? 1;

        try {
            $sale = $this->saleService->checkout(
                items:          $request->input('items'),
                cashTendered:   (float) $request->input('cash_tendered'),
                storeId:        (int) $storeId,
                customerId:     $request->input('customer_id'),
                discountType:   (string) ($request->input('discount_type') ?? ''),
                discountAmount: (float) ($request->input('discount_amount') ?? 0),
            );

            return response()->json([
                'message' => 'Sale completed successfully!',
                'sale_id' => $sale->id,
                'change'  => $sale->change_amount,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function receipt(int $id)
    {
        $sale = Sale::with(['items', 'cashier', 'customer'])->findOrFail($id);
        return view('admin.pos.receipt', compact('sale'));
    }
}
