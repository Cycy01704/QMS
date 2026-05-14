<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $transactionId = $request->input('transaction_id');
        $windowId = $request->input('window_id');
        $operatorId = $request->input('operator_id');

        $query = Queue::with(['transaction', 'window', 'servedBy'])
            ->whereBetween('queue_date', [$dateFrom, $dateTo]);

        if ($transactionId) {
            $query->where('transaction_id', $transactionId);
        }

        if ($windowId) {
            $query->where('window_id', $windowId);
        }

        if ($operatorId) {
            $query->where('served_by', $operatorId);
        }

        if ($request->has('export')) {
            return $this->exportCsv($query->latest()->get());
        }

        $queues = $query->latest()->get();

        $summary = [
            'total' => $queues->count(),
            'completed' => $queues->where('status', 'completed')->count(),
            'skipped' => $queues->where('status', 'skipped')->count(),
            'cancelled' => $queues->where('status', 'cancelled')->count(),
            'waiting' => $queues->where('status', 'waiting')->count(),
            'serving' => $queues->where('status', 'serving')->count(),
        ];

        $transactions = Transaction::all();
        $windows = \App\Models\Window::all();
        $operators = \App\Models\User::where('role', 'operator')->get();

        // Chart Data: Volume by Date
        $dailyVolume = $queues->groupBy(function($item) {
            return $item->queue_date->format('M d');
        })->map->count();
        $dailyVolumeLabels = $dailyVolume->keys()->toArray();
        $dailyVolumeValues = $dailyVolume->values()->toArray();

        // Chart Data: Status Distribution (Aligned with user sequence: Completed, Waiting, Serving, Skipped, Cancelled)
        $statusOrder = ['completed', 'waiting', 'serving', 'skipped', 'cancelled'];
        $statusCountsRaw = $queues->groupBy('status')->map->count();
        
        $statusLabels = [];
        $statusValues = [];
        foreach ($statusOrder as $status) {
            $statusLabels[] = ucfirst($status);
            $statusValues[] = $statusCountsRaw[$status] ?? 0;
        }

        // Chart Data: Service Breakdown
        $serviceCounts = $queues->groupBy(function($item) {
            return $item->transaction->name ?? 'Unknown';
        })->map->count();
        $serviceLabels = $serviceCounts->keys()->toArray();
        $serviceValues = $serviceCounts->values()->toArray();

        return view('admin.reports.index', compact(
            'queues', 'summary', 'transactions', 'windows', 'operators', 
            'dateFrom', 'dateTo', 'transactionId', 'windowId', 'operatorId',
            'dailyVolumeLabels', 'dailyVolumeValues', 'statusLabels', 'statusValues', 'serviceLabels', 'serviceValues'
        ));
    }

    protected function exportCsv($queues)
    {
        $fileName = 'qms_report_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Queue Number', 'Transaction', 'Status', 'Window', 'Served By', 'Called At', 'Completed At', 'Date'];

        $callback = function() use($queues, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($queues as $queue) {
                fputcsv($file, [
                    $queue->queue_number,
                    $queue->transaction->name ?? 'N/A',
                    ucfirst($queue->status),
                    $queue->window->name ?? 'N/A',
                    $queue->servedBy->name ?? 'N/A',
                    $queue->called_at?->format('h:i A') ?? 'N/A',
                    $queue->completed_at?->format('h:i A') ?? 'N/A',
                    $queue->queue_date->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
