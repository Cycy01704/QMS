<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Transaction;
use App\Models\Window;
use App\Events\QueueCreated;
use App\Events\QueueCalled;
use App\Events\QueueUpdated;

class QueueService
{
    /**
     * Generate a new queue ticket for the given transaction type.
     */
    public function generateTicket(Transaction $transaction): Queue
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
            $today = now()->toDateString();

            // Lock the last record for update to prevent race conditions
            $lastQueue = Queue::where('transaction_id', $transaction->id)
                ->where('queue_date', $today)
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $nextNumber = $lastQueue
                ? (int) substr($lastQueue->queue_number, strlen($transaction->prefix)) + 1
                : 1;

            $queueNumber = $transaction->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $queue = Queue::create([
                'queue_number' => $queueNumber,
                'transaction_id' => $transaction->id,
                'status' => 'waiting',
                'queue_date' => $today,
            ]);

            QueueCreated::dispatch($queue);

            return $queue;
        });
    }

    /**
     * Get the next waiting queue for the given window's transaction types.
     */
    public function getNextWaiting(Window $window): ?Queue
    {
        $transactionIds = $window->transactions()->pluck('transactions.id');

        return Queue::where('status', 'waiting')
            ->where('queue_date', now()->toDateString())
            ->whereIn('transaction_id', $transactionIds)
            ->orderBy('created_at')
            ->orderBy('id')
            ->first();
    }

    /**
     * Call the next queue for the given window.
     */
    public function callNext(Window $window): ?Queue
    {
        $queue = $this->getNextWaiting($window);

        if (!$queue) {
            return null;
        }

        $queue->update([
            'status' => 'serving',
            'window_id' => $window->id,
            'served_by' => $window->operator_id,
            'called_at' => now(),
        ]);

        $queue = $queue->fresh(['transaction', 'window']);
        QueueCalled::dispatch($queue);

        return $queue;
    }

    /**
     * Complete the currently serving queue.
     */
    public function complete(Queue $queue): Queue
    {
        $queue->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $queue = $queue->fresh(['transaction', 'window']);
        QueueUpdated::dispatch($queue);

        return $queue;
    }

    /**
     * Skip the currently serving queue.
     */
    public function skip(Queue $queue): Queue
    {
        $queue->update([
            'status' => 'skipped',
            'completed_at' => now(),
        ]);

        $queue = $queue->fresh(['transaction', 'window']);
        QueueUpdated::dispatch($queue);

        return $queue;
    }

    /**
     * Transfer a queue to a different window (placed at top of waiting list).
     */
    public function transfer(Queue $queue, Window $targetWindow, ?int $newTransactionId = null): Queue
    {
        $updateData = [
            'status' => 'waiting',
            'window_id' => $targetWindow->id,
            'served_by' => null,
            'called_at' => null,
        ];

        if ($newTransactionId) {
            $updateData['transaction_id'] = $newTransactionId;
        }

        $queue->update($updateData);

        $queue = $queue->fresh(['transaction', 'window']);
        QueueUpdated::dispatch($queue);

        return $queue;
    }

    /**
     * Cancel a queue ticket.
     */
    public function cancel(Queue $queue): Queue
    {
        $queue->update([
            'status' => 'cancelled',
            'completed_at' => now(),
        ]);

        $queue = $queue->fresh(['transaction', 'window']);
        QueueUpdated::dispatch($queue);

        return $queue;
    }

    /**
     * Get today's queue statistics.
     */
    public function getTodayStats(): array
    {
        $today = now()->toDateString();

        return [
            'total' => Queue::where('queue_date', $today)->count(),
            'waiting' => Queue::where('queue_date', $today)->where('status', 'waiting')->count(),
            'serving' => Queue::where('queue_date', $today)->where('status', 'serving')->count(),
            'completed' => Queue::where('queue_date', $today)->where('status', 'completed')->count(),
            'skipped' => Queue::where('queue_date', $today)->where('status', 'skipped')->count(),
        ];
    }
}
