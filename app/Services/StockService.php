<?php

namespace App\Services;

use App\Events\LowStockDetected;
use App\Models\Stock;
use App\Services\Support\WarehouseInventoryCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Update stock quantities and invalidate cache.
     * Dispatches LowStockDetected event when quantity falls below threshold.
     */
    public function update(Stock $stock, Request $request): Stock
    {
        return DB::transaction(function () use ($stock, $request) {
            /**
             * Update stock quantities from request.
             */
            $stock->on_hand_quantity = (float) $request->on_hand_quantity;
            $stock->save();

            /**
             * Invalidate warehouse inventory cache.
             */
            WarehouseInventoryCache::forget($stock->warehouse_id);

            /**
             * Dispatch LowStockDetected event if below threshold.
             */
            $this->checkLowStock($stock);

            return $stock;
        });
    }

    private function checkLowStock(Stock $stock): void
    {
        $stock->loadMissing('inventoryItem');

        if (
            $stock->on_hand_quantity >= 0 &&
            $stock->on_hand_quantity <= $stock->inventoryItem->low_stock_threshold
        ) {
            event(new LowStockDetected(
                $stock,
                $stock->inventoryItem,
                (float) $stock->on_hand_quantity
            ));
        }
    }
}
