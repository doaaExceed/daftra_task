<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'inventory_item_id' => $this->inventory_item_id,
            'on_hand_quantity' => (float) $this->on_hand_quantity,
            'reserved_quantity' => (float) $this->reserved_quantity,
            'transferred_quantity' => (float) $this->transferred_quantity,
            'warehouse' => $this->whenLoaded('warehouse', fn () => new WarehouseResource($this->warehouse)),
            'inventory_item' => $this->whenLoaded('inventoryItem', fn () => new InventoryItemResource($this->inventoryItem)),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
