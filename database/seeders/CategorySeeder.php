<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            'Elektronik',
            'Fashion',
            'Makanan & Minuman',
            'Perawatan Pribadi',
            'Peralatan Rumah Tangga',
            'Buku & Media',
        ];

        foreach ($categories as $index => $name) {
            DB::table('categories')->updateOrInsert([
                'name' => $name,
            ], [
                'slug' => Str::slug($name) . ($index + 1),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
