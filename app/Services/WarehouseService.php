<?php

namespace App\Services;

use App\Models\Warehouse;
use App\Services\Support\WarehouseInventoryCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class WarehouseService
{
    /**
     * List warehouses with optional pagination.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Warehouse>|\Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function listWarehouses($request)
    {
        $query = Warehouse::query()->orderBy('id','desc');

        if ($request->get('queryType') === 'all') {
            return $query->get();
        }

        return $query->paginate($request->get('perPage',15));
    }


    /**
     * Find warehouse by ID. Returns null when not found.
     */
    public function findWarehouse(int $id): ?Warehouse
    {
        return Warehouse::find($id);
    }

    /**
     * Retrieve warehouse inventory from cache or database.
     *
     * @return \Illuminate\Support\Collection<int, \App\Models\Stock>
     */
    public function getWarehouseInventory(Warehouse $warehouse): SupportCollection
    {
        return WarehouseInventoryCache::get($warehouse);
    }
}
