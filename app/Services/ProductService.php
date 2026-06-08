<?php

namespace App\Services;

use App\Events\ProductUpdated;
use App\Models\Product;
use App\Models\ProductImage;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\UploadedFile;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
    ) {}

    public function create(array $data, array $images = []): Product
    {
        if (empty($data['barcode'])) {
            $data['barcode'] = Product::generateBarcode();
        }

        $data['sync_status'] = 'pending';

        $product = $this->productRepository->create($data);

        $this->storeImages($product, $images);

        event(new ProductUpdated($product));

        return $product;
    }

    public function update(Product $product, array $data, array $images = []): Product
    {
        if (empty($data['barcode'])) {
            $data['barcode'] = $product->barcode;
        }

        $data['sync_status'] = 'pending';

        $product = $this->productRepository->update($product, $data);

        $this->storeImages($product, $images);

        event(new ProductUpdated($product));

        return $product;
    }

    public function delete(Product $product): bool
    {
        foreach ($product->images as $image) {
            $this->deleteImageFile($image->image_path);
        }

        return $this->productRepository->delete($product);
    }

    public function deleteImage(ProductImage $image): void
    {
        $wasPrimary = $image->is_primary;
        $productId  = $image->product_id;

        $this->deleteImageFile($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $next = ProductImage::where('product_id', $productId)->orderBy('sort_order')->first();
            if ($next) $next->update(['is_primary' => true]);
        }
    }

    private function storeImages(Product $product, array $images): void
    {
        if (empty($images)) return;

        $existingCount = $product->images()->count();

        foreach ($images as $index => $image) {
            /** @var UploadedFile $image */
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

    private function deleteImageFile(string $path): void
    {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
