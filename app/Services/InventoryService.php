<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Repositories\Contracts\ProductRepositoryInterface;

class InventoryService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
    ) {}

    public function deductStock(
        Product $product,
        int     $quantity,
        ?int    $adminId = null,
        ?int    $storeId = null,
        ?int    $referenceId = null,
    ): void {
        $before = $product->stock_quantity;
        $this->productRepository->decrementStock($product, $quantity);
        $after = $before - $quantity;

        StockMovement::create([
            'store_id'        => $storeId ?? $product->store_id,
            'product_id'      => $product->id,
            'admin_id'        => $adminId,
            'type'            => 'sale',
            'quantity'        => -$quantity,
            'quantity_before' => $before,
            'quantity_after'  => $after,
            'reference_type'  => 'Sale',
            'reference_id'    => $referenceId,
            'sync_status'     => 'pending',
        ]);
    }

    public function addStock(
        Product $product,
        int     $quantity,
        string  $type = 'purchase',
        ?int    $adminId = null,
        ?int    $storeId = null,
        ?int    $referenceId = null,
        ?string $note = null,
    ): void {
        $before = $product->stock_quantity;
        $this->productRepository->incrementStock($product, $quantity);
        $after = $before + $quantity;

        StockMovement::create([
            'store_id'        => $storeId ?? $product->store_id,
            'product_id'      => $product->id,
            'admin_id'        => $adminId,
            'type'            => $type,
            'quantity'        => $quantity,
            'quantity_before' => $before,
            'quantity_after'  => $after,
            'reference_type'  => ucfirst($type),
            'reference_id'    => $referenceId,
            'note'            => $note,
            'sync_status'     => 'pending',
        ]);
    }

    public function adjustStock(
        Product $product,
        int     $newQuantity,
        ?int    $adminId = null,
        ?string $note = null,
    ): void {
        $before   = $product->stock_quantity;
        $delta    = $newQuantity - $before;

        $product->update(['stock_quantity' => $newQuantity]);

        StockMovement::create([
            'store_id'        => $product->store_id,
            'product_id'      => $product->id,
            'admin_id'        => $adminId,
            'type'            => 'adjustment',
            'quantity'        => $delta,
            'quantity_before' => $before,
            'quantity_after'  => $newQuantity,
            'note'            => $note,
            'sync_status'     => 'pending',
        ]);
    }
}
