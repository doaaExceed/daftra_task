<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockTransferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'source_warehouse_id' => $this->source_warehouse_id,
            'destination_warehouse_id' => $this->destination_warehouse_id,
            'sender_id' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'open_date' => $this->open_date?->toIso8601String(),
            'transferred_date' => $this->transferred_date?->toIso8601String(),
            'completed_date' => $this->completed_date?->toIso8601String(),
            'status' => $this->status,
            'notes' => $this->notes,
            'source_warehouse' => $this->whenLoaded('sourceWarehouse', fn () => new WarehouseResource($this->sourceWarehouse)),
            'destination_warehouse' => $this->whenLoaded('destinationWarehouse', fn () => new WarehouseResource($this->destinationWarehouse)),
            'sender' => $this->whenLoaded('sender'),
            'receiver' => $this->whenLoaded('receiver'),
            'items' => StockTransferItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
