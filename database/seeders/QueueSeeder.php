<?php

namespace Database\Seeders;

use App\Models\Queue;
use App\Models\Transaction;
use App\Models\Window;
use Illuminate\Database\Seeder;

class QueueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $today = now()->toDateString();
        $transactions = Transaction::all();
        $windows = Window::with('transactions')->get();

        foreach ($transactions as $transaction) {
            // Generate 6-8 queues per transaction type
            $count = rand(6, 8);

            for ($i = 1; $i <= $count; $i++) {
                $queueNumber = $transaction->prefix . str_pad($i, 3, '0', STR_PAD_LEFT);

                // Determine status distribution
                if ($i <= 3) {
                    $status = 'completed';
                } elseif ($i == 4) {
                    $status = 'serving';
                } elseif ($i == 5) {
                    $status = 'skipped';
                } else {
                    $status = 'waiting';
                }

                // Find a matching window for this transaction
                $window = $windows->first(function ($w) use ($transaction) {
                    return $w->transactions->contains($transaction->id);
                });

                $data = [
                    'queue_number' => $queueNumber,
                    'transaction_id' => $transaction->id,
                    'status' => $status,
                    'queue_date' => $today,
                ];

                if (in_array($status, ['serving', 'completed', 'skipped'])) {
                    $data['window_id'] = $window?->id;
                    $data['served_by'] = $window?->operator_id;
                    $data['called_at'] = now()->subMinutes(($count - $i) * 5);
                }

                if ($status === 'completed') {
                    $data['completed_at'] = now()->subMinutes(($count - $i) * 5 - 3);
                }

                Queue::create($data);
            }
        }
    }
}
