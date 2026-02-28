<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionDetailSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // For simplicity map some product ids to transaction ids
        $details = [
            // transaction 1
            ['transaction_id' => 1, 'product_id' => 11, 'quantity' => 2, 'price' => 75.00, 'discount' => 0],
            ['transaction_id' => 1, 'product_id' => 6, 'quantity' => 10, 'price' => 25.00, 'discount' => 0],

            // transaction 2
            ['transaction_id' => 2, 'product_id' => 2, 'quantity' => 1, 'price' => 12000.00, 'discount' => 100.00],
            ['transaction_id' => 2, 'product_id' => 3, 'quantity' => 2, 'price' => 750.00, 'discount' => 0],

            // transaction 3
            ['transaction_id' => 3, 'product_id' => 1, 'quantity' => 1, 'price' => 3500.00, 'discount' => 0],
            ['transaction_id' => 3, 'product_id' => 10, 'quantity' => 1, 'price' => 2200.00, 'discount' => 0],

            // transaction 4
            ['transaction_id' => 4, 'product_id' => 6, 'quantity' => 4, 'price' => 25.00, 'discount' => 2.50],
        ];

        foreach ($details as $d) {
            $lineTotal = ($d['price'] * $d['quantity']) - ($d['discount'] * $d['quantity']);

            DB::table('transaction_details')->insert([
                'transaction_id' => $d['transaction_id'],
                'product_id' => $d['product_id'],
                'quantity' => $d['quantity'],
                'unit_price' => $d['price'],
                'discount_per_item' => $d['discount'],
                'line_total' => $lineTotal,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }   
}
