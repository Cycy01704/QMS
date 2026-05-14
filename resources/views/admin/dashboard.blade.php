<x-admin-layout>
    <x-slot:title>Dashboard</x-slot:title>
    <x-slot:breadcrumb>Dashboard</x-slot:breadcrumb>

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Dashboard</h4>
            <p class="text-muted mb-0">Today's queue overview — {{ now()->format('l, F j, Y') }}</p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-navy">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Queues</div>
                        <div class="stat-value">{{ $stats['total'] }}</div>
                    </div>
                    <div class="stat-icon bg-navy">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Waiting</div>
                        <div class="stat-value">{{ $stats['waiting'] }}</div>
                    </div>
                    <div class="stat-icon bg-warning-soft">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-red">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Now Serving</div>
                        <div class="stat-value">{{ $stats['serving'] }}</div>
                    </div>
                    <div class="stat-icon bg-red">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Completed</div>
                        <div class="stat-value">{{ $stats['completed'] }}</div>
                    </div>
                    <div class="stat-icon bg-success-soft">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card stat-info">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Active Windows</div>
                        <div class="stat-value">{{ $activeWindows }}</div>
                    </div>
                    <div class="stat-icon bg-info-soft">
                        <i class="bi bi-window-desktop"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card stat-navy">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Operators</div>
                        <div class="stat-value">{{ $totalOperators }}</div>
                    </div>
                    <div class="stat-icon bg-navy">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Today's Hourly Volume</h6>
                </div>
                <div class="card-body" style="height: 300px; position: relative;">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar3 me-2 text-primary"></i>Last 7 Days</h6>
                </div>
                <div class="card-body" style="height: 300px; position: relative;">
                    <canvas id="dailyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Queues by Transaction Type --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Queues by Type</h6>
                    <span class="badge bg-primary bg-opacity-10 text-primary">Distribution</span>
                </div>
                <div class="card-body">
                    <div class="mb-4" style="height: 200px; position: relative;">
                        <canvas id="txnPieChart"></canvas>
                    </div>
                    @foreach($queuesByTransaction as $txn)
                    <div class="d-flex justify-content-between align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-pill" style="min-width: 35px;">{{ $txn->prefix }}</span>
                            <span class="fw-medium">{{ $txn->name }}</span>
                        </div>
                        <span class="fw-bold font-outfit fs-5">{{ $txn->today_count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Activity</h6>
                </div>
                <div class="card-body p-0">
                    <div class="qms-table">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Queue #</th>
                                    <th>Type</th>
                                    <th>Window</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentQueues as $queue)
                                <tr class="animate-fade-in">
                                    <td>
                                        <span class="fw-bold font-outfit">{{ $queue->queue_number }}</span>
                                    </td>
                                    <td>{{ $queue->transaction->name ?? '—' }}</td>
                                    <td>{{ $queue->window->name ?? '—' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $queue->status }}">{{ ucfirst($queue->status) }}</span>
                                    </td>
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $queue->created_at->format('h:i A') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No queues yet today</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hourly Chart
            new Chart(document.getElementById('hourlyChart'), {
                type: 'line',
                data: {
                    labels: @json($hourlyLabels),
                    datasets: [{
                        label: 'Queues',
                        data: @json($hourlyData),
                        borderColor: '#1e3a8a',
                        backgroundColor: 'rgba(30, 58, 138, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#1e3a8a'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // Daily Chart
            new Chart(document.getElementById('dailyChart'), {
                type: 'bar',
                data: {
                    labels: @json($dailyLabels),
                    datasets: [{
                        label: 'Total Queues',
                        data: @json($dailyData),
                        backgroundColor: '#3b82f6',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // Pie Chart
            new Chart(document.getElementById('txnPieChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($queuesByTransaction->pluck('name')),
                    datasets: [{
                        data: @json($queuesByTransaction->pluck('today_count')),
                        backgroundColor: [
                            '#1e3a8a', '#3b82f6', '#60a5fa', '#93c5fd', '#bfdbfe'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>
</x-admin-layout>
