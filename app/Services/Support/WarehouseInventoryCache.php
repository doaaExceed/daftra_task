<?php

namespace App\Services\Support;

use App\Models\Warehouse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class WarehouseInventoryCache
{
    /**
     * Generate cache key for warehouse inventory.
     */
    public static function key(int $warehouseId): string
    {
        return "warehouse_inventory_{$warehouseId}";
    }

    /**
     * Get cache TTL in seconds from config.
     */
    public static function ttl(): int
    {
        return (int) config('inventory.warehouse_inventory_cache_ttl', 60);
    }

    /**
     * Retrieve warehouse inventory from cache or load from database.
     */
    public static function get(Warehouse $warehouse): Collection
    {
        return Cache::remember(
            self::key($warehouse->id),
            self::ttl(),
            fn () => $warehouse->stocks()->with('inventoryItem')->get()
        );
    }

    /**
     * Invalidate warehouse inventory cache.
     */
    public static function forget(int $warehouseId): void
    {
        Cache::forget(self::key($warehouseId));
    }
}
