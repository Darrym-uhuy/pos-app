<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $categories = [
            [
                'name' => 'Pelanggan VIP',
                'description' => 'Pelanggan dengan status VIP mendapatkan diskon dan prioritas layanan tertinggi',
            ],
            [
                'name' => 'Pelanggan Reguler',
                'description' => 'Pelanggan dengan transaksi regular dan normal',
            ],
            [
                'name' => 'Pelanggan Wholesale',
                'description' => 'Pelanggan yang berbelanja dalam jumlah besar dengan harga khusus',
            ],
            [
                'name' => 'Pelanggan Baru',
                'description' => 'Pelanggan baru yang baru saja mendaftar di sistem',
            ],
        ];

        foreach ($categories as $index => $data) {
            DB::table('customer_categories')->updateOrInsert([
                'name' => $data['name'],
            ], [
                'slug' => Str::slug($data['name']),
                'description' => $data['description'],
                'is_active' => true,
                'sort_order' => $index,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
