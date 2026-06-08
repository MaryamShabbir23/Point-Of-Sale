<?php

namespace App\Services;

use App\Events\SaleCompleted;
use App\Events\StockLow;
use App\Models\Sale;
use App\Models\TaxSetting;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\SaleRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        private SaleRepositoryInterface   $saleRepository,
        private ProductRepositoryInterface $productRepository,
        private InventoryService           $inventoryService,
    ) {}

    /**
     * Process a POS checkout.
     *
     * @param  array  $items      [['product_id' => X, 'quantity' => Y], ...]
     * @param  float  $cashTendered
     * @param  int    $storeId
     * @param  int|null $customerId
     * @return Sale
     *
     * @throws \Exception on insufficient stock
     */
    public function checkout(
        array   $items,
        float   $cashTendered,
        int     $storeId,
        ?int    $customerId     = null,
        string  $discountType   = '',
        float   $discountAmount = 0.0,
    ): Sale {
        $subtotal = 0;
        $lineData = [];

        // Pre-validate stock for all items before touching the DB
        foreach ($items as $item) {
            $product = $this->productRepository->findById((int) $item['product_id']);

            if (!$product || $product->store_id !== $storeId) {
                throw new \InvalidArgumentException("Product not found: {$item['product_id']}");
            }

            if ($product->stock_quantity < $item['quantity']) {
                throw new \RuntimeException(
                    "Insufficient stock for \"{$product->name}\". Available: {$product->stock_quantity}"
                );
            }

            $lineSub   = round($product->price * $item['quantity'], 2);
            $subtotal += $lineSub;

            $lineData[] = compact('product', 'lineSub') + ['quantity' => (int) $item['quantity']];
        }

        // Enforce discount cap: max PKR 200 and cannot exceed subtotal
        $discountAmount = min($discountAmount, 200.0, $subtotal);
        $discountAmount = round($discountAmount, 2);

        // Fetch the store's default active tax rate
        $taxSetting  = TaxSetting::where('store_id', $storeId)
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();

        $taxRate     = $taxSetting ? (float) $taxSetting->rate : 0.0;
        $isInclusive = $taxSetting ? (bool) $taxSetting->is_inclusive : false;
        $taxBase     = round($subtotal - $discountAmount, 2);

        if ($isInclusive) {
            // Tax already inside the price — extract it
            // tax = taxBase × rate / (100 + rate)
            $tax   = $taxRate > 0 ? round($taxBase * $taxRate / (100 + $taxRate), 2) : 0.0;
            $total = $taxBase; // Total does not change for inclusive tax
        } else {
            // Exclusive — add tax on top
            $tax   = round($taxBase * ($taxRate / 100), 2);
            $total = round($taxBase + $tax, 2);
        }

        $change = round($cashTendered - $total, 2);

        if ($cashTendered < $total) {
            throw new \InvalidArgumentException(
                "Cash tendered ($cashTendered) is less than total ($total)."
            );
        }

        return DB::transaction(function () use ($lineData, $subtotal, $discountType, $discountAmount, $tax, $total, $cashTendered, $change, $storeId, $customerId) {
            $sale = $this->saleRepository->create([
                'store_id'        => $storeId,
                'cashier_id'      => Auth::guard('admin')->id(),
                'customer_id'     => $customerId,
                'subtotal'        => $subtotal,
                'discount_type'   => $discountAmount > 0 ? ($discountType ?: 'fixed') : null,
                'discount_amount' => $discountAmount,
                'tax'             => $tax,
                'total'           => $total,
                'payment_method'  => 'cash',
                'cash_tendered'   => $cashTendered,
                'change_amount'   => $change,
                'sync_status'     => 'pending',
            ]);

            foreach ($lineData as $line) {
                $product  = $line['product'];
                $quantity = $line['quantity'];

                $this->saleRepository->addItem($sale, [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'barcode'      => $product->barcode,
                    'quantity'     => $quantity,
                    'unit_price'   => $product->price,
                    'cost_price'   => $product->cost_price,
                    'subtotal'     => $line['lineSub'],
                    'sync_status'  => 'pending',
                ]);

                $this->inventoryService->deductStock(
                    product:     $product,
                    quantity:    $quantity,
                    adminId:     Auth::guard('admin')->id(),
                    storeId:     $storeId,
                    referenceId: $sale->id,
                );

                if ($product->fresh()->isLowStock()) {
                    event(new StockLow($product));
                }
            }

            event(new SaleCompleted($sale));

            return $sale;
        });
    }
}
