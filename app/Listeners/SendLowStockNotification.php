<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendLowStockNotification implements ShouldQueue
{
    public function handle(LowStockDetected $event): void
    {
        Log::info('LowStockDetected: Would send email to admin', [
            'inventory_item_id' => $event->inventoryItem->id,
            'warehouse_id' => $event->stock->warehouse_id,
            'quantity' => $event->quantity,
            'threshold' => $event->inventoryItem->low_stock_threshold,
        ]);
    }
}
