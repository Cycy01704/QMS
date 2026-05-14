<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Window;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class WindowController extends Controller
{
    public function index()
    {
        $windows = Window::with(['operator', 'transactions'])->latest()->get();
        return view('admin.windows.index', compact('windows'));
    }

    public function create()
    {
        $operators = User::where('role', 'operator')->where('is_active', true)->get();
        $transactions = Transaction::active()->get();
        return view('admin.windows.create', compact('operators', 'transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'operator_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'transactions' => 'required|array|min:1',
            'transactions.*' => 'exists:transactions,id',
        ]);

        $window = Window::create([
            'name' => $validated['name'],
            'operator_id' => $validated['operator_id'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $window->transactions()->sync($validated['transactions']);

        return redirect()->route('admin.windows.index')
            ->with('success', 'Window created successfully.');
    }

    public function edit(Window $window)
    {
        $window->load('transactions');
        $operators = User::where('role', 'operator')->where('is_active', true)->get();
        $transactions = Transaction::active()->get();
        return view('admin.windows.edit', compact('window', 'operators', 'transactions'));
    }

    public function update(Request $request, Window $window)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'operator_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'transactions' => 'required|array|min:1',
            'transactions.*' => 'exists:transactions,id',
        ]);

        $window->update([
            'name' => $validated['name'],
            'operator_id' => $validated['operator_id'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $window->transactions()->sync($validated['transactions']);

        return redirect()->route('admin.windows.index')
            ->with('success', 'Window updated successfully.');
    }

    public function destroy(Window $window)
    {
        $windowName = $window->name;
        $window->delete();

        \App\Models\AuditLog::log('deleted', "Deleted service window: {$windowName}", $window);

        return redirect()->route('admin.windows.index')
            ->with('success', 'Window deleted successfully.');
    }
}
