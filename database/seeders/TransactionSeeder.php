<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $transactions = [
            ['user_id' => 2, 'customer_id' => 2, 'payment_method' => 'cash', 'subtotal' => 750.00, 'tax' => 0, 'discount' => 0, 'total' => 750.00, 'amount_paid' => 750.00, 'change' => 0, 'status' => 'completed'],
            ['user_id' => 3, 'customer_id' => 1, 'payment_method' => 'transfer', 'subtotal' => 2400.00, 'tax' => 120.00, 'discount' => 200.00, 'total' => 2320.00, 'amount_paid' => 2320.00, 'change' => 0, 'status' => 'completed'],
            ['user_id' => 2, 'customer_id' => null, 'payment_method' => 'credit_card', 'subtotal' => 1200.00, 'tax' => 60.00, 'discount' => 0, 'total' => 1260.00, 'amount_paid' => 1260.00, 'change' => 0, 'status' => 'completed'],
            ['user_id' => 1, 'customer_id' => 6, 'payment_method' => 'cash', 'subtotal' => 200.00, 'tax' => 0, 'discount' => 10.00, 'total' => 190.00, 'amount_paid' => 200.00, 'change' => 10.00, 'status' => 'completed'],
        ];

        foreach ($transactions as $t) {
            DB::table('transactions')->insert(array_merge($t, [
                'transaction_number' => strtoupper(Str::random(8)),
                'notes' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
