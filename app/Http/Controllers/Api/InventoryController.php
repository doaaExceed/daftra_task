<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\StockResource;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryController extends Controller
{
    public function __construct(private InventoryService $inventoryService) {}

    public function index(Request $request): JsonResponse
    {
        $result = $this->inventoryService->list($request);

        if ($result instanceof LengthAwarePaginator) {
            return ApiResponse::paginated($result, StockResource::collection($result));
        }

        return ApiResponse::success(['data' => StockResource::collection($result)], '', 200);
    }
}
