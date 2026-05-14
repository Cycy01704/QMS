<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            [
                'name' => 'Cashier',
                'prefix' => 'C',
                'icon' => 'cash-stack',
                'description' => 'Payment and financial transactions',
                'is_active' => true,
            ],
            [
                'name' => 'Registrar',
                'prefix' => 'R',
                'icon' => 'person-vcard',
                'description' => 'Registration and records management',
                'is_active' => true,
            ],
            [
                'name' => 'Enrollment',
                'prefix' => 'E',
                'icon' => 'mortarboard',
                'description' => 'Student enrollment services',
                'is_active' => true,
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
