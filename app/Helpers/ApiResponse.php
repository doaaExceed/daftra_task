<?php

namespace App\Helpers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Return successful JSON response with optional message.
     */
    public static function success(array $data = [], string $message = '', int $status = 200): JsonResponse
    {
        $response = $message ? array_merge(['message' => $message], $data) : $data;

        return response()->json($response, $status);
    }

    /**
     * Return error JSON response.
     */
    public static function error(string $message, int $status = 422): JsonResponse
    {
        return response()->json(['message' => $message], $status);
    }

    /**
     * Return 404 Not Found JSON response.
     */
    public static function notFound(string $message = 'Resource not found.'): JsonResponse
    {
        return response()->json(['message' => $message], 404);
    }

    /**
     * Return paginated JSON response with data and meta.
     */
    public static function paginated(LengthAwarePaginator $paginator, mixed $data = null): JsonResponse
    {
        $items = $data ?? $paginator->items();

        return response()->json([
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ], 200);
    }
}
