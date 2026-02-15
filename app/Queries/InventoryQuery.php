<?php
namespace App\Queries;

use App\Models\Stock;

class InventoryQuery
{
    /**
     * Build inventory query with optional filters and search.
     */
    public function build($request)
    {
        $query = Stock::query()->with(['warehouse','inventoryItem']);

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('inventoryItem', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('price_min') || $request->filled('price_max')) {
            $query->whereHas('inventoryItem', function ($q) use ($request) {
                if ($request->filled('price_min')) {
                    $q->where('price', '>=', $request->price_min);
                }
                if ($request->filled('price_max')) {
                    $q->where('price', '<=', $request->price_max);
                }
            });
        }

        $query->orderBy('id', 'desc');

        return $query;
    }
}

