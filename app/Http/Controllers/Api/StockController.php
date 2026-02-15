<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateStockRequest;
use App\Http\Resources\StockResource;
use App\Models\Stock;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;

class StockController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function update(UpdateStockRequest $request, Stock $stock): JsonResponse
    {
        $stock = $this->stockService->update($stock, $request);

        return ApiResponse::success(
            ['data' => new StockResource($stock->load('warehouse', 'inventoryItem'))],
            'Stock updated successfully.',
            200
        );
    }
}
