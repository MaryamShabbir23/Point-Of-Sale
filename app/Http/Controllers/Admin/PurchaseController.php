<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Services\InventoryService;
use App\Services\StoreContextService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use Validator;

class PurchaseController extends Controller
{
    public function __construct(
        private StoreContextService $storeContext,
        private InventoryService    $inventoryService,
    ) {}

    public function index()
    {
        Session::put('active_tab', 'purchases');
        $storeId   = $this->storeContext->currentStoreId();
        $purchases = Purchase::with('supplier')
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->withCount('items')
            ->latest()
            ->get();

        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        Session::put('active_tab', 'purchases');
        $storeId   = $this->storeContext->currentStoreId();
        $suppliers = Supplier::where('is_active', 1)->orderBy('name')->get();
        $stores    = $this->storeContext->isSuperAdmin() && !$storeId
            ? \App\Models\Store::where('is_active', 1)->orderBy('name')->get()
            : collect();

        $productsJson = Product::when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'barcode', 'cost_price', 'store_id'])
            ->map(function ($p) {
                return [
                    'id'       => $p->id,
                    'name'     => $p->name,
                    'barcode'  => $p->barcode ?? '',
                    'cost'     => (float) $p->cost_price,
                    'store_id' => $p->store_id,
                ];
            })
            ->values()
            ->toJson();

        return view('admin.purchases.add', compact('suppliers', 'productsJson', 'storeId', 'stores'));
    }

    public function store(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $validator = Validator::make($request->all(), [
            'store_id'                  => 'required|exists:stores,id',
            'supplier_id'               => 'nullable|exists:suppliers,id',
            'purchase_date'             => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|integer|exists:products,id',
            'items.*.quantity'          => 'required|integer|min:1',
            'items.*.unit_cost'         => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => validationErrorsToString($validator->errors())], 400);
        }

        // Use the form's store_id (submitted for super admin) or fall back to session store
        $storeId = (int) ($request->store_id ?? $this->storeContext->currentStoreId() ?? 1);
        $adminId = Auth::guard('admin')->id();

        $purchase = DB::transaction(function () use ($request, $storeId, $adminId) {
            $subtotal = 0;
            $lineData = [];

            foreach ($request->items as $line) {
                $product  = Product::findOrFail($line['product_id']);
                $lineSub  = round($line['unit_cost'] * $line['quantity'], 2);
                $subtotal += $lineSub;
                $lineData[] = compact('product', 'lineSub') + [
                    'quantity'  => (int) $line['quantity'],
                    'unit_cost' => (float) $line['unit_cost'],
                ];
            }

            $purchase = Purchase::create([
                'store_id'         => $storeId,
                'supplier_id'      => $request->supplier_id ?: null,
                'received_by'      => $adminId,
                'reference_number' => $request->reference_number,
                'subtotal'         => $subtotal,
                'tax'              => 0,
                'total'            => $subtotal,
                'status'           => 'received',
                'purchase_date'    => $request->purchase_date,
                'note'             => $request->note,
                'sync_status'      => 'pending',
            ]);

            foreach ($lineData as $line) {
                PurchaseItem::create([
                    'purchase_id'       => $purchase->id,
                    'product_id'        => $line['product']->id,
                    'product_name'      => $line['product']->name,
                    'quantity'          => $line['quantity'],
                    'quantity_received' => $line['quantity'],
                    'unit_cost'         => $line['unit_cost'],
                    'subtotal'          => $line['lineSub'],
                ]);

                // Add stock + log movement
                $this->inventoryService->addStock(
                    product:     $line['product'],
                    quantity:    $line['quantity'],
                    type:        'purchase',
                    adminId:     $adminId,
                    storeId:     $storeId,
                    referenceId: $purchase->id,
                );

                // Update product cost price to latest purchase price
                $line['product']->update(['cost_price' => $line['unit_cost']]);
            }

            return $purchase;
        });

        return response()->json([
            'message'  => 'Purchase recorded and stock updated!',
            'redirect' => 'purchase/view/' . $purchase->id,
        ]);
    }

    public function view(int $id)
    {
        Session::put('active_tab', 'purchases');
        $purchase = Purchase::with(['supplier', 'items.product', 'receiver'])->find($id);
        if (!$purchase) {
            return redirect('admin/purchases')->with('error_message', 'Purchase not found.');
        }
        return view('admin.purchases.view', compact('purchase'));
    }

    public function destroy(Request $request): JsonResponse
    {
        if (!$request->ajax()) abort(400);

        $purchase = Purchase::findOrFail($request->id);

        if ($purchase->status === 'received') {
            return response()->json(['message' => 'Cannot delete a received purchase. Reverse stock manually first.'], 400);
        }

        $purchase->delete();
        return response()->json(['message' => 'Purchase deleted successfully!']);
    }
}
