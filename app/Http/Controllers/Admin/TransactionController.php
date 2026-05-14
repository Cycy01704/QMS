<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::withCount([
            'queues as today_count' => fn($q) => $q->where('queue_date', now()->toDateString()),
        ])->latest()->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('admin.transactions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'required|string|max:5|unique:transactions,prefix|alpha_num',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['prefix'] = strtoupper($validated['prefix']);

        $transaction = Transaction::create($validated);

        \App\Models\AuditLog::log('created', "Created transaction type: {$transaction->name}", $transaction);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction type created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        return view('admin.transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'prefix' => 'required|string|max:5|alpha_num|unique:transactions,prefix,' . $transaction->id,
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['prefix'] = strtoupper($validated['prefix']);

        $transaction->update($validated);

        \App\Models\AuditLog::log('updated', "Updated transaction type: {$transaction->name}", $transaction);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction type updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transactionName = $transaction->name;
        $transaction->delete();

        \App\Models\AuditLog::log('deleted', "Deleted transaction type: {$transactionName}", $transaction);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction type deleted successfully.');
    }
}
