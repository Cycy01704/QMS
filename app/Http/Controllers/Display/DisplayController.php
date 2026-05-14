<?php

namespace App\Http\Controllers\Display;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Window;

class DisplayController extends Controller
{
    public function index()
    {
        $windows = Window::with(['operator', 'transactions'])->active()->get();

        $servingQueues = Queue::with(['transaction', 'window'])
            ->where('status', 'serving')
            ->where('queue_date', now()->toDateString())
            ->get()
            ->keyBy('window_id');

        $upcomingQueues = Queue::with('transaction')
            ->where('status', 'waiting')
            ->where('queue_date', now()->toDateString())
            ->orderBy('created_at')
            ->orderBy('id')
            ->take(10)
            ->get();

        // Fetch up to 5 tickers
        $tickers = [];
        for ($i = 1; $i <= 5; $i++) {
            $val = \App\Models\Setting::get("display_ticker_$i");
            if ($val) $tickers[] = $val;
        }
        
        // Fallback if none set
        if (empty($tickers)) {
            $tickers[] = \App\Models\Setting::get('display_ticker', 'Welcome to our facility! Please wait for your number to be called.');
        }

        return view('display.index', compact('windows', 'servingQueues', 'upcomingQueues', 'tickers'));
    }

    /**
     * API endpoint for real-time polling (fallback for non-WebSocket setups).
     */
    public function data()
    {
        $windows = Window::with(['operator', 'transactions'])->active()->get();

        $servingQueues = Queue::with(['transaction', 'window'])
            ->where('status', 'serving')
            ->where('queue_date', now()->toDateString())
            ->get()
            ->keyBy('window_id');

        $upcomingQueues = Queue::with('transaction')
            ->where('status', 'waiting')
            ->where('queue_date', now()->toDateString())
            ->orderBy('created_at')
            ->orderBy('id')
            ->take(10)
            ->get();

        $tickers = [];
        for ($i = 1; $i <= 5; $i++) {
            $val = \App\Models\Setting::get("display_ticker_$i");
            if ($val) $tickers[] = $val;
        }
        if (empty($tickers)) {
            $tickers[] = \App\Models\Setting::get('display_ticker', 'Welcome to our facility! Please wait for your number to be called.');
        }

        return response()->json([
            'windows' => $windows,
            'serving' => $servingQueues,
            'upcoming' => $upcomingQueues,
            'tickers' => $tickers,
        ]);
    }
}
