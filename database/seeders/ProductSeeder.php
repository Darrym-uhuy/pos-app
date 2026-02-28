<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $products = [
            ['name' => 'Smartphone X1', 'category_id' => 1, 'price' => 3500.00, 'cost' => 2500.00, 'stock' => 25],
            ['name' => 'Laptop Pro 15', 'category_id' => 1, 'price' => 12000.00, 'cost' => 9000.00, 'stock' => 10],
            ['name' => 'Headphones NoiseMax', 'category_id' => 1, 'price' => 750.00, 'cost' => 450.00, 'stock' => 40],
            ['name' => 'T-Shirt Cotton Basic', 'category_id' => 2, 'price' => 120.00, 'cost' => 50.00, 'stock' => 100],
            ['name' => 'Sneakers RunFast', 'category_id' => 2, 'price' => 650.00, 'cost' => 350.00, 'stock' => 60],
            ['name' => 'Biskuit Rasa Coklat', 'category_id' => 3, 'price' => 25.00, 'cost' => 10.00, 'stock' => 200],
            ['name' => 'Kopi Bubuk Special', 'category_id' => 3, 'price' => 95.00, 'cost' => 40.00, 'stock' => 80],
            ['name' => 'Shampoo Herbal', 'category_id' => 4, 'price' => 45.00, 'cost' => 20.00, 'stock' => 120],
            ['name' => 'Set Panci Stainless', 'category_id' => 5, 'price' => 800.00, 'cost' => 480.00, 'stock' => 15],
            ['name' => 'Vacuum Cleaner 2000W', 'category_id' => 5, 'price' => 2200.00, 'cost' => 1500.00, 'stock' => 8],
            ['name' => 'Novel: Petualangan', 'category_id' => 6, 'price' => 75.00, 'cost' => 30.00, 'stock' => 70],
        ];

        foreach ($products as $p) {
            $sku = strtoupper(Str::substr(Str::slug($p['name']), 0, 6)) . '-' . rand(1000, 9999);
            DB::table('products')->updateOrInsert([
                'name' => $p['name'],
            ], [
                'category_id' => $p['category_id'],
                'sku' => $sku,
                'slug' => Str::slug($p['name']),
                'description' => $p['name'] . ' - deskripsi singkat',
                'price' => $p['price'],
                'cost' => $p['cost'],
                'stock' => $p['stock'],
                'reorder_level' => max(5, (int)($p['stock'] * 0.2)),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
