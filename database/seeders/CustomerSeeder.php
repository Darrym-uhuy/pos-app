<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $customers = [
            ['name' => 'PT. Sinar Jaya', 'email' => 'purchasing@sinarjaya.co.id', 'phone' => '021-55667788', 'customer_type' => 'wholesale', 'address' => 'Jl. Industri No.10, Jakarta'],
            ['name' => 'Toko Rizki', 'email' => 'owner@tokorizki.com', 'phone' => '081234567890', 'customer_type' => 'retail', 'address' => 'Jl. Merdeka 5, Bandung'],
            ['name' => 'Budi Santoso', 'email' => 'budi.s@example.com', 'phone' => '082112345678', 'customer_type' => 'retail', 'address' => 'Jl. Kenanga 3, Surabaya'],
            ['name' => 'CV. Makmur Sentosa', 'email' => 'sales@makmur.co.id', 'phone' => '031-77889900', 'customer_type' => 'wholesale', 'address' => 'Jl. Raya Industri 12, Semarang'],
            ['name' => 'Nina Makeup', 'email' => 'nina@beautyshop.id', 'phone' => '085612345678', 'customer_type' => 'retail', 'address' => 'Jl. Melati 8, Yogyakarta'],
            ['name' => 'Warung Makan Sederhana', 'email' => 'warung@sedap.com', 'phone' => '08199887766', 'customer_type' => 'retail', 'address' => 'Jl. Pahlawan 2, Medan'],
        ];

        foreach ($customers as $c) {
            DB::table('customers')->updateOrInsert([
                'name' => $c['name'],
            ], [
                'email' => $c['email'],
                'phone' => $c['phone'],
                'address' => $c['address'],
                'customer_type' => $c['customer_type'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
