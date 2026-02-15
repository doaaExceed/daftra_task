<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'inventory_item_id',
        'on_hand_quantity',
        'reserved_quantity',
        'transferred_quantity',
    ];

    protected function casts(): array
    {
        return [
            'on_hand_quantity' => 'decimal:15',
            'reserved_quantity' => 'decimal:15',
            'transferred_quantity' => 'decimal:15',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }
}
