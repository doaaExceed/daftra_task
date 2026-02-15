<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockTransferItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stock_transfer_id' => $this->stock_transfer_id,
            'inventory_item_id' => $this->inventory_item_id,
            'quantity' => (float) $this->quantity,
            'current_on_hand_quantity' => $this->current_on_hand_quantity !== null ? (float) $this->current_on_hand_quantity : null,
            'inventory_item' => $this->whenLoaded('inventoryItem', fn () => new InventoryItemResource($this->inventoryItem)),
        ];
    }
}
