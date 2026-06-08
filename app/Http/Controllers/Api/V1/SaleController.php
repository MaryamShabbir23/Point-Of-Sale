<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CheckoutRequest;
use App\Http\Resources\SaleResource;
use App\Repositories\Contracts\SaleRepositoryInterface;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(
        private SaleRepositoryInterface $saleRepository,
        private SaleService             $saleService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $storeId = $request->integer('store_id') ?: null;
        $sales   = $this->saleRepository->allForStore($storeId);
        return response()->json(SaleResource::collection($sales));
    }

    public function show(string $uuid): JsonResponse
    {
        $sale = $this->saleRepository->findByUuid($uuid);
        if (!$sale) return response()->json(['message' => 'Not found.'], 404);
        return response()->json(new SaleResource($sale->load('items')));
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        try {
            $sale = $this->saleService->checkout(
                items:        $request->input('items'),
                cashTendered: (float) $request->input('cash_tendered'),
                storeId:      (int) $request->input('store_id'),
                customerId:   $request->input('customer_id'),
            );

            return response()->json([
                'message' => 'Sale completed.',
                'sale'    => new SaleResource($sale->load('items')),
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function pending(Request $request): JsonResponse
    {
        $storeId = $request->integer('store_id');
        $sales   = $this->saleRepository->pendingSyncForStore($storeId);
        return response()->json(SaleResource::collection($sales));
    }
}
