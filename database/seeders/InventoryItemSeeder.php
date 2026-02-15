<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'لابتوب HP', 'sku' => 'LAP-HP-001', 'description' => 'لابتوب HP لمعالجة الأعمال', 'price' => 15000, 'low_stock_threshold' => 5],
            ['name' => 'لابتوب Dell', 'sku' => 'LAP-DELL-001', 'description' => 'لابتوب Dell للأعمال', 'price' => 12000, 'low_stock_threshold' => 5],
            ['name' => 'ماوس لاسلكي', 'sku' => 'MOU-001', 'description' => 'ماوس لاسلكي USB', 'price' => 150, 'low_stock_threshold' => 20],
            ['name' => 'كيبورد عربي', 'sku' => 'KEY-001', 'description' => 'كيبورد عربي إنجليزي', 'price' => 250, 'low_stock_threshold' => 15],
            ['name' => 'شاشة 24 بوصة', 'sku' => 'MON-24-001', 'description' => 'شاشة LCD 24 بوصة', 'price' => 3500, 'low_stock_threshold' => 10],
            ['name' => 'طابعة ليزر', 'sku' => 'PRT-LASER-001', 'description' => 'طابعة ليزر أسود وأبيض', 'price' => 2000, 'low_stock_threshold' => 3],
        ];

        foreach ($items as $item) {
            InventoryItem::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'low_stock_threshold' => $item['low_stock_threshold'],
                ]
            );
        }
    }
}
