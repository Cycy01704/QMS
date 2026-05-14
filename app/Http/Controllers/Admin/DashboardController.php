<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Window;
use App\Services\QueueService;

class DashboardController extends Controller
{
    public function index(QueueService $queueService)
    {
        $stats = $queueService->getTodayStats();

        $recentQueues = Queue::with(['transaction', 'window', 'servedBy'])
            ->today()
            ->latest()
            ->take(15)
            ->get();

        $queuesByTransaction = Transaction::withCount([
            'queues as today_count' => fn($q) => $q->where('queue_date', now()->toDateString()),
        ])->active()->get();

        $totalOperators = User::where('role', 'operator')->count();
        $activeWindows = Window::active()->count();

        // Hourly stats for today (8 AM - 6 PM)
        $hourlyStatsRaw = Queue::today()
            ->selectRaw('HOUR(created_at) as hour, count(*) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('count', 'hour')
            ->toArray();
        
        $hourlyLabels = [];
        $hourlyData = [];
        for ($i = 8; $i <= 18; $i++) {
            $label = ($i > 12 ? ($i - 12) . 'PM' : ($i == 12 ? '12PM' : $i . 'AM'));
            $hourlyLabels[] = $label;
            $hourlyData[] = $hourlyStatsRaw[$i] ?? 0;
        }

        // Last 7 days stats
        $dailyStatsRaw = Queue::where('queue_date', '>=', now()->subDays(6)->toDateString())
            ->selectRaw('queue_date, count(*) as count')
            ->groupBy('queue_date')
            ->orderBy('queue_date')
            ->get();

        $dailyLabels = [];
        $dailyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dailyLabels[] = now()->subDays($i)->format('M d');
            $dailyData[] = $dailyStatsRaw->where('queue_date', $date)->first()->count ?? 0;
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentQueues',
            'queuesByTransaction',
            'totalOperators',
            'activeWindows',
            'hourlyLabels',
            'hourlyData',
            'dailyLabels',
            'dailyData'
        ));
    }
}
