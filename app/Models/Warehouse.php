<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location'];

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'stocks')
            ->withPivot('on_hand_quantity', 'reserved_quantity', 'transferred_quantity')
            ->withTimestamps();
    }

    public function sourceTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'source_warehouse_id');
    }

    public function destinationTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'destination_warehouse_id');
    }
}
