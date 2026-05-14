<x-admin-layout>
    <x-slot:title>Reports</x-slot:title>
    <x-slot:breadcrumb>Reports</x-slot:breadcrumb>

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Queue Reports</h4>
        <p class="text-muted mb-0">View and filter queue data by date and type</p>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label fw-semibold">From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Service Type</label>
                    <select name="transaction_id" class="form-select">
                        <option value="">All Services</option>
                        @foreach($transactions as $txn)
                            <option value="{{ $txn->id }}" {{ $transactionId == $txn->id ? 'selected' : '' }}>{{ $txn->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Window</label>
                    <select name="window_id" class="form-select">
                        <option value="">All Windows</option>
                        @foreach($windows as $win)
                            <option value="{{ $win->id }}" {{ $windowId == $win->id ? 'selected' : '' }}>{{ $win->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Operator</label>
                    <select name="operator_id" class="form-select">
                        <option value="">All Operators</option>
                        @foreach($operators as $op)
                            <option value="{{ $op->id }}" {{ $operatorId == $op->id ? 'selected' : '' }}>{{ $op->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy flex-grow-1"><i class="bi bi-funnel me-1"></i> Filter</button>
                    <button type="submit" name="export" value="1" class="btn btn-outline-success" title="Export to CSV">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-2 mb-4">
        <div class="col">
            <div class="stat-card text-center" style="border-top: 4px solid #10b981;">
                <div class="stat-value fw-bold" style="font-size: 1.8rem;">{{ $summary['completed'] }}</div>
                <div class="stat-label text-uppercase" style="font-size: 0.7rem; color: #64748b;">Completed</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center" style="border-top: 4px solid #f59e0b;">
                <div class="stat-value fw-bold" style="font-size: 1.8rem;">{{ $summary['waiting'] }}</div>
                <div class="stat-label text-uppercase" style="font-size: 0.7rem; color: #64748b;">Waiting</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center" style="border-top: 4px solid #ef4444;">
                <div class="stat-value fw-bold" style="font-size: 1.8rem;">{{ $summary['serving'] }}</div>
                <div class="stat-label text-uppercase" style="font-size: 0.7rem; color: #64748b;">Serving</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center" style="border-top: 4px solid #e2e8f0;">
                <div class="stat-value fw-bold" style="font-size: 1.8rem;">{{ $summary['skipped'] }}</div>
                <div class="stat-label text-uppercase" style="font-size: 0.7rem; color: #64748b;">Skipped</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card text-center" style="border-top: 4px solid #e2e8f0;">
                <div class="stat-value fw-bold" style="font-size: 1.8rem;">{{ $summary['cancelled'] }}</div>
                <div class="stat-label text-uppercase" style="font-size: 0.7rem; color: #64748b;">Cancelled</div>
            </div>
        </div>
    </div>

    {{-- Graphs --}}
    @if($queues->count() > 0)
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0">Volume Over Time</h6>
                </div>
                <div class="card-body" style="height: 300px; position: relative;">
                    <canvas id="volumeChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0">Status Distribution</h6>
                </div>
                <div class="card-body" style="height: 300px; position: relative;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0">Service Breakdown</h6>
                </div>
                <div class="card-body" style="height: 300px; position: relative;">
                    <canvas id="serviceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info border-0 shadow-sm mb-4">
        <i class="bi bi-info-circle me-2"></i> No data available for the selected filters to generate charts.
    </div>
    @endif

    {{-- Data Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="qms-table">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Queue #</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Window</th>
                            <th>Served By</th>
                            <th>Called At</th>
                            <th>Completed At</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($queues as $queue)
                        <tr>
                            <td><span class="fw-bold font-outfit">{{ $queue->queue_number }}</span></td>
                            <td>{{ $queue->transaction->name ?? '—' }}</td>
                            <td><span class="badge badge-{{ $queue->status }}">{{ ucfirst($queue->status) }}</span></td>
                            <td>{{ $queue->window->name ?? '—' }}</td>
                            <td>{{ $queue->servedBy->name ?? '—' }}</td>
                            <td class="text-muted">{{ $queue->called_at?->format('h:i A') ?? '—' }}</td>
                            <td class="text-muted">{{ $queue->completed_at?->format('h:i A') ?? '—' }}</td>
                            <td class="text-muted">{{ $queue->queue_date->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No records found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($queues->count() > 0)
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Chart === 'undefined') {
                console.error("Chart.js library failed to load.");
                return;
            }

            try {
                // Volume Chart
                const volumeCtx = document.getElementById('volumeChart').getContext('2d');
                new Chart(volumeCtx, {
                    type: 'line',
                    data: {
                        labels: @json($dailyVolumeLabels),
                        datasets: [{
                            label: 'Tickets',
                            data: @json($dailyVolumeValues, JSON_NUMERIC_CHECK),
                            borderColor: '#1e3a8a',
                            backgroundColor: 'rgba(30, 58, 138, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });

                // Status Chart
                const statusCtx = document.getElementById('statusChart').getContext('2d');
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($statusLabels),
                        datasets: [{
                            data: @json($statusValues, JSON_NUMERIC_CHECK),
                            backgroundColor: [
                                '#10b981', // Completed (Green)
                                '#f59e0b', // Waiting (Yellow)
                                '#ef4444', // Serving (Red)
                                '#9ca3af', // Skipped (Grey)
                                '#4b5563'  // Cancelled (Dark Grey)
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { 
                                position: 'bottom', 
                                labels: { boxWidth: 10, padding: 10, font: { size: 11 } } 
                            } 
                        }
                    }
                });

                // Service Chart
                const serviceCtx = document.getElementById('serviceChart').getContext('2d');
                new Chart(serviceCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($serviceLabels),
                        datasets: [{
                            label: 'Tickets',
                            data: @json($serviceValues, JSON_NUMERIC_CHECK),
                            backgroundColor: '#3b82f6'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: { legend: { display: false } },
                        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
            } catch (e) {
                console.error("Chart initialization failed:", e);
            }
        });
    </script>
    @endpush
    @endif
</x-admin-layout>
