<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Window;
use App\Services\QueueService;
use App\Events\QueueCalled;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $window = Window::where('operator_id', $user->id)->with('transactions')->first();

        if (!$window) {
            return view('operator.no-window');
        }

        $currentServing = Queue::with('transaction')
            ->where('window_id', $window->id)
            ->where('status', 'serving')
            ->where('queue_date', now()->toDateString())
            ->first();

        $transactionIds = $window->transactions->pluck('id');

        $waitingQueues = Queue::with('transaction')
            ->whereIn('transaction_id', $transactionIds)
            ->where('status', 'waiting')
            ->where('queue_date', now()->toDateString())
            ->orderBy('created_at')
            ->get();

        $recentHistory = Queue::with('transaction')
            ->where('window_id', $window->id)
            ->whereIn('status', ['completed', 'skipped'])
            ->where('queue_date', now()->toDateString())
            ->latest('completed_at')
            ->take(10)
            ->get();

        $otherWindows = Window::with('transactions')
            ->where('id', '!=', $window->id)
            ->active()
            ->get();

        $allTransactions = \App\Models\Transaction::all();

        return view('operator.dashboard', compact(
            'window', 'currentServing', 'waitingQueues', 'recentHistory', 'otherWindows', 'allTransactions'
        ));
    }

    public function callNext(QueueService $queueService)
    {
        $user = auth()->user();
        $window = Window::where('operator_id', $user->id)->first();

        if (!$window) {
            return back()->with('error', 'No window assigned.');
        }

        // Check if already serving
        $currentServing = Queue::where('window_id', $window->id)
            ->where('status', 'serving')
            ->where('queue_date', now()->toDateString())
            ->first();

        if ($currentServing) {
            return back()->with('error', 'Please complete or skip the current queue first.');
        }

        $queue = $queueService->callNext($window);

        if (!$queue) {
            return back()->with('info', 'No waiting queues available.');
        }

        return back()->with('success', "Now serving {$queue->queue_number}");
    }

    public function recall()
    {
        $user = auth()->user();
        $window = Window::where('operator_id', $user->id)->first();

        $currentServing = Queue::with(['transaction', 'window'])
            ->where('window_id', $window->id)
            ->where('status', 'serving')
            ->where('queue_date', now()->toDateString())
            ->first();

        if (!$currentServing) {
            return back()->with('error', 'No queue currently being served.');
        }

        QueueCalled::dispatch($currentServing);

        return back()->with('success', "Re-calling {$currentServing->queue_number}");
    }

    public function complete(Queue $queue, QueueService $queueService)
    {
        $queueService->complete($queue);
        return back()->with('success', "Queue {$queue->queue_number} completed.");
    }

    public function skip(Queue $queue, QueueService $queueService)
    {
        $queueService->skip($queue);
        return back()->with('success', "Queue {$queue->queue_number} skipped.");
    }

    public function cancel(Queue $queue, QueueService $queueService)
    {
        $queueService->cancel($queue);
        return back()->with('success', "Queue {$queue->queue_number} cancelled.");
    }

    public function transfer(Request $request, Queue $queue, QueueService $queueService)
    {
        $validated = $request->validate([
            'target_window_id' => 'required|exists:windows,id',
            'new_transaction_id' => 'nullable|exists:transactions,id',
        ]);

        $targetWindow = Window::findOrFail($validated['target_window_id']);
        $newTransactionId = $validated['new_transaction_id'] ?? null;

        $queueService->transfer($queue, $targetWindow, $newTransactionId);

        return back()->with('success', "Queue {$queue->queue_number} transferred to {$targetWindow->name}.");
    }
}
