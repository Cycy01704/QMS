<x-admin-layout>
    <x-slot:title>Transactions</x-slot:title>
    <x-slot:breadcrumb>Transactions</x-slot:breadcrumb>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Transaction Types</h4>
            <p class="text-muted mb-0">Manage queue transaction categories</p>
        </div>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-navy">
            <i class="bi bi-plus-lg me-1"></i> Add Transaction
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="qms-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Prefix</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Today's Queues</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td class="fs-4 text-navy">
                                <i class="bi bi-{{ $transaction->icon ?? 'tag' }}"></i>
                            </td>
                            <td>
                                <span class="badge bg-primary rounded-pill fs-6 font-outfit">{{ $transaction->prefix }}</span>
                            </td>
                            <td class="fw-semibold">{{ $transaction->name }}</td>
                            <td class="text-muted">{{ Str::limit($transaction->description, 50) }}</td>
                            <td>
                                <span class="fw-bold font-outfit fs-5">{{ $transaction->today_count }}</span>
                            </td>
                            <td>
                                @if($transaction->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.transactions.edit', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" onsubmit="return confirm('Delete this transaction type?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No transaction types found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
