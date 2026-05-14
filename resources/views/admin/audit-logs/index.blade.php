<x-admin-layout>
    <x-slot:title>Audit Logs</x-slot:title>
    <x-slot:breadcrumb>Audit Logs</x-slot:breadcrumb>

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">System Audit Logs</h4>
        <p class="text-muted mb-0">Track administrative actions and system changes</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="qms-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Model</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td class="text-muted small">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <span class="fw-semibold">{{ $log->user->name ?? 'System' }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $log->action === 'deleted' ? 'bg-danger' : ($log->action === 'created' ? 'bg-success' : 'bg-info') }} bg-opacity-10 {{ $log->action === 'deleted' ? 'text-danger' : ($log->action === 'created' ? 'text-success' : 'text-info') }}">
                                    {{ ucfirst($log->action) }}
                                </span>
                            </td>
                            <td>{{ $log->description }}</td>
                            <td class="small text-muted">
                                {{ $log->model_type ? basename(str_replace('\\', '/', $log->model_type)) . ' #' . $log->model_id : '—' }}
                            </td>
                            <td class="small text-muted">{{ $log->ip_address }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No audit logs found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</x-admin-layout>
