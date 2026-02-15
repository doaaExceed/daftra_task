<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::all();
        $items = InventoryItem::all();

        foreach ($warehouses as $warehouse) {
            foreach ($items as $item) {
                Stock::firstOrCreate(
                    [
                        'warehouse_id' => $warehouse->id,
                        'inventory_item_id' => $item->id,
                    ],
                    [
                        'on_hand_quantity' => rand(10, 100),
                        'reserved_quantity' => 0,
                        'transferred_quantity' => 0,
                    ]
                );
            }
        }
    }
}
