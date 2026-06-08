<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $storeId  = $request->integer('store_id') ?: null;
        $products = $storeId
            ? $this->productRepository->allForStore($storeId)
            : collect();

        return response()->json(ProductResource::collection($products));
    }

    public function show(string $uuid): JsonResponse
    {
        $product = $this->productRepository->findByUuid($uuid);
        if (!$product) return response()->json(['message' => 'Not found.'], 404);
        return response()->json(new ProductResource($product));
    }

    public function pending(Request $request): JsonResponse
    {
        $storeId  = $request->integer('store_id');
        $products = $this->productRepository->pendingSyncForStore($storeId);
        return response()->json(ProductResource::collection($products));
    }
}
