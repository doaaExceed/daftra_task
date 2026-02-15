<?php

namespace App\Events;

use App\Models\InventoryItem;
use App\Models\Stock;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockDetected
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Stock $stock,
        public InventoryItem $inventoryItem,
        public float $quantity
    ) {}
}
