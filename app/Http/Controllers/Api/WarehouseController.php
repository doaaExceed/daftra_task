<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\StockResource;
use App\Http\Resources\WarehouseResource;
use App\Services\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class WarehouseController extends Controller
{
    public function __construct(private WarehouseService $warehouseService) {}

    public function index(Request $request): JsonResponse
    {
        $warehouses = $this->warehouseService->listWarehouses($request);

        if ($warehouses instanceof LengthAwarePaginator) {
            return ApiResponse::paginated($warehouses, WarehouseResource::collection($warehouses));
        }

        return ApiResponse::success(['data' => WarehouseResource::collection($warehouses)], '', 200);
    }

    public function inventory(int $id): JsonResponse
    {
        $warehouse = $this->warehouseService->findWarehouse($id);

        if (! $warehouse) {
            return ApiResponse::notFound('Warehouse not found.');
        }

        $stocks = $this->warehouseService->getWarehouseInventory($warehouse);

        return ApiResponse::success([
            'data' => StockResource::collection($stocks),
            'warehouse' => new WarehouseResource($warehouse),
        ], '', 200);
    }
}
