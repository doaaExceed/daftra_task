<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryItemResource;
use App\Services\InventoryItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryItemController extends Controller
{
    public function __construct(private InventoryItemService $inventoryItemService) {}

    public function index(Request $request): JsonResponse
    {
        $result = $this->inventoryItemService->list($request);

        if ($result instanceof LengthAwarePaginator) {
            return ApiResponse::paginated($result, InventoryItemResource::collection($result));
        }

        return ApiResponse::success(['data' => InventoryItemResource::collection($result)], '', 200);
    }
}
