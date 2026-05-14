<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Queue;
use App\Models\Setting;
use App\Services\QueueService;
use App\Services\PrintService;
use Illuminate\Http\Request;

class KioskController extends Controller
{
    protected $printService;

    public function __construct(PrintService $printService)
    {
        $this->printService = $printService;
    }
    public function welcome()
    {
        return view('kiosk.welcome');
    }

    public function index()
    {
        $transactions = Transaction::active()->get();
        return view('kiosk.index', compact('transactions'));
    }

    public function store(Request $request, QueueService $queueService)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
        ]);

        $transaction = Transaction::findOrFail($validated['transaction_id']);
        $queue = $queueService->generateTicket($transaction);
        $queue->load('transaction');

        // Auto-print disabled server-side due to DYMO driver incompatibility
        // $this->printService->printTicket($queue);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'queue_id' => $queue->id,
                'queue_number' => $queue->queue_number,
                'transaction_name' => $queue->transaction->name,
            ]);
        }

        return view('kiosk.ticket', compact('queue'));
    }

    public function print(Queue $queue)
    {
        $siteName = Setting::get('site_name', 'Queue Management System');
        $siteLogo = Setting::get('site_logo');
        $paperWidth = Setting::get('ticket_width', '80');
        $paperHeight = Setting::get('ticket_height', '150');
        return view('kiosk.print', compact('queue', 'siteName', 'siteLogo', 'paperWidth', 'paperHeight'));
    }
}
