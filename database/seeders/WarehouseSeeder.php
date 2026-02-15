<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            ['name' => 'مخزن القاهرة الرئيسي', 'location' => 'القاهرة - مدينة نصر'],
            ['name' => 'مخزن الإسكندرية', 'location' => 'الإسكندرية - سموحة'],
            ['name' => 'مخزن الجيزة', 'location' => 'الجيزة - الشيخ زايد'],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::firstOrCreate(
                ['name' => $warehouse['name']],
                ['location' => $warehouse['location']]
            );
        }
    }
}
