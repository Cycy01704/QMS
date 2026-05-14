<?php

namespace Database\Seeders;

use App\Models\Window;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class WindowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operators = User::where('role', 'operator')->get();
        $cashier = Transaction::where('prefix', 'C')->first();
        $registrar = Transaction::where('prefix', 'R')->first();
        $enrollment = Transaction::where('prefix', 'E')->first();

        // Window 1 → Cashier, assigned to Operator 1
        $window1 = Window::create([
            'name' => 'Window 1',
            'operator_id' => $operators[0]->id ?? null,
            'is_active' => true,
        ]);
        if ($cashier) {
            $window1->transactions()->attach($cashier->id);
        }

        // Window 2 → Registrar, assigned to Operator 2
        $window2 = Window::create([
            'name' => 'Window 2',
            'operator_id' => $operators[1]->id ?? null,
            'is_active' => true,
        ]);
        if ($registrar) {
            $window2->transactions()->attach($registrar->id);
        }

        // Window 3 → Cashier + Enrollment, assigned to Operator 3
        $window3 = Window::create([
            'name' => 'Window 3',
            'operator_id' => $operators[2]->id ?? null,
            'is_active' => true,
        ]);
        $transactionIds = array_filter([$cashier?->id, $enrollment?->id]);
        if (!empty($transactionIds)) {
            $window3->transactions()->attach($transactionIds);
        }
    }
}
