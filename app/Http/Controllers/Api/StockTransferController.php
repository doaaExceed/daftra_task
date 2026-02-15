<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeTransferStatusRequest;
use App\Http\Requests\StockTransferRequest;
use App\Http\Requests\UpdateStockTransferRequest;
use App\Http\Resources\StockTransferResource;
use App\Models\StockTransfer;
use App\Services\StockTransferService;
use Illuminate\Http\JsonResponse;

class StockTransferController extends Controller
{
    public function __construct(private StockTransferService $service) {}

    public function index(\Illuminate\Http\Request $request): JsonResponse
    {
        $transfers = $this->service->list($request);
        return ApiResponse::paginated($transfers, StockTransferResource::collection($transfers));
    }

    public function store(StockTransferRequest $request): JsonResponse
    {
        try {
            $transfer = $this->service->store($request);
            return ApiResponse::success(
                ['data' => new StockTransferResource($transfer->load(['items.inventoryItem', 'sourceWarehouse', 'destinationWarehouse', 'sender', 'receiver']))],
                'Transfer created successfully.',
                201
            );
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }

    public function show(StockTransfer $stock_transfer): JsonResponse
    {
        return ApiResponse::success([
            'data' => new StockTransferResource(
                $stock_transfer->load(['items.inventoryItem', 'sourceWarehouse', 'destinationWarehouse', 'sender', 'receiver'])
            ),
        ], '', 200);
    }

    public function update(UpdateStockTransferRequest $request, StockTransfer $stock_transfer): JsonResponse
    {
        try {
            $stock_transfer = $this->service->update($stock_transfer, $request->validated());
            return ApiResponse::success(['data' => new StockTransferResource($stock_transfer)], 'Transfer updated successfully.');
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }

    public function changeStatus(ChangeTransferStatusRequest $request, StockTransfer $stock_transfer): JsonResponse
    {
        try {
            $stock_transfer = $this->service->changeStatus($stock_transfer, $request->status);
            return ApiResponse::success(['data' => new StockTransferResource($stock_transfer)], 'Transfer status updated successfully.');
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }

    public function destroy(StockTransfer $stock_transfer): JsonResponse
    {
        try {
            $this->service->delete($stock_transfer);
            return ApiResponse::success([], 'Transfer deleted successfully.');
        } catch (\InvalidArgumentException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }
}
