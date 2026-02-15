<?php

namespace App\Queries;

use App\Models\InventoryItem;

class InventoryItemQuery
{
    /**
     * Build inventory items query with optional search and price filters.
     */
    public function build($request)
    {
        $query = InventoryItem::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        $query->orderBy('id', 'desc');

        return $query;
    }
}
