<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Operator Dashboard — QMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body style="background: var(--qms-gray);">
    {{-- Top Bar --}}
    <nav class="navbar navbar-dark" style="background: var(--qms-navy);">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold font-outfit d-flex align-items-center">
                @if($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="me-3" style="max-height: 45px;">
                @else
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                @endif
                {{ $siteName }} — {{ $window->name }}
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50 small">
                    <i class="bi bi-person-fill me-1"></i>{{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row g-4">
            {{-- Left: Current Serving + Actions --}}
            <div class="col-lg-5">
                {{-- Now Serving Card --}}
                <div class="operator-current {{ $currentServing ? 'has-queue' : '' }} mb-4">
                    <div class="current-label">Now Serving</div>
                    @if($currentServing)
                        <div class="current-number">{{ $currentServing->queue_number }}</div>
                        <div class="current-transaction">{{ $currentServing->transaction->name }}</div>
                    @else
                        <div class="current-number" style="font-size: 2.5rem; opacity: 0.5;">—</div>
                        <div class="current-transaction">No queue being served</div>
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="operator-actions">
                    @if(!$currentServing)
                        <form method="POST" action="{{ route('operator.call-next') }}">
                            @csrf
                            <button type="submit" class="action-btn btn btn-navy w-100">
                                <i class="bi bi-megaphone-fill"></i>
                                Call Next
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('operator.recall') }}">
                            @csrf
                            <button type="submit" class="action-btn btn btn-outline-navy w-100">
                                <i class="bi bi-arrow-repeat"></i>
                                Recall
                            </button>
                        </form>
                        <form method="POST" action="{{ route('operator.complete', $currentServing) }}">
                            @csrf
                            <button type="submit" class="action-btn btn btn-success w-100">
                                <i class="bi bi-check-circle-fill"></i>
                                Complete
                            </button>
                        </form>
                        <form method="POST" action="{{ route('operator.skip', $currentServing) }}">
                            @csrf
                            <button type="submit" class="action-btn btn btn-warning text-dark w-100">
                                <i class="bi bi-skip-forward-fill"></i>
                                Skip
                            </button>
                        </form>
                        <form method="POST" action="{{ route('operator.cancel', $currentServing) }}" onsubmit="return confirm('Are you sure you want to cancel this ticket?')">
                            @csrf
                            <button type="submit" class="action-btn btn btn-outline-danger w-100 mt-2">
                                <i class="bi bi-trash-fill"></i>
                                Cancel
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Transfer --}}
                @if($currentServing && $otherWindows->count() > 0)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-arrow-left-right me-2 text-info"></i>Transfer Queue</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('operator.transfer', $currentServing) }}">
                            @csrf
                            <div class="mb-2">
                                <label class="small text-muted mb-1">Target Window</label>
                                <select name="target_window_id" class="form-select" required>
                                    <option value="">Select window...</option>
                                    @foreach($otherWindows as $w)
                                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted mb-1">New Service Type (Optional)</label>
                                <select name="new_transaction_id" class="form-select">
                                    <option value="">Keep current ({{ $currentServing->transaction->name }})</option>
                                    @foreach($allTransactions as $t)
                                        @if($t->id != $currentServing->transaction_id)
                                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-info text-white w-100">
                                <i class="bi bi-send-fill me-2"></i>Transfer Customer
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Waiting Queue + History --}}
            <div class="col-lg-7">
                {{-- Waiting Queues --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-hourglass-split me-2 text-warning"></i>Waiting Queue</h6>
                        <span class="badge bg-warning bg-opacity-10 text-warning fs-6">{{ $waitingQueues->count() }}</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="qms-table">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Queue Number</th>
                                        <th>Type</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($waitingQueues as $i => $queue)
                                    <tr class="animate-slide-in">
                                        <td>{{ $i + 1 }}</td>
                                        <td><span class="fw-bold font-outfit fs-5">{{ $queue->queue_number }}</span></td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $queue->transaction->name }}</span></td>
                                        <td class="text-muted">{{ $queue->created_at->format('h:i A') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No waiting queues</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Recent History --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-muted"></i>Recent History</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="qms-table">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Queue #</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentHistory as $queue)
                                    <tr>
                                        <td><span class="fw-bold font-outfit">{{ $queue->queue_number }}</span></td>
                                        <td>{{ $queue->transaction->name }}</td>
                                        <td><span class="badge badge-{{ $queue->status }}">{{ ucfirst($queue->status) }}</span></td>
                                        <td class="text-muted">{{ $queue->completed_at?->format('h:i A') ?? '—' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">No history yet</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Toastify Notifications --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        @if(session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 4000,
                close: true,
                gravity: "bottom",
                position: "right",
                stopOnFocus: true,
                style: { background: "linear-gradient(to right, #1e3a8a, #3b82f6)", borderRadius: "10px" }
            }).showToast();
        @endif

        @if(session('error'))
            Toastify({
                text: "{{ session('error') }}",
                duration: 5000,
                close: true,
                gravity: "bottom",
                position: "right",
                stopOnFocus: true,
                style: { background: "#dc3545", borderRadius: "10px" }
            }).showToast();
        @endif

        @if(session('info'))
            Toastify({
                text: "{{ session('info') }}",
                duration: 4000,
                close: true,
                gravity: "bottom",
                position: "right",
                stopOnFocus: true,
                style: { background: "#0dcaf0", borderRadius: "10px" }
            }).showToast();
        @endif
    </script>

    {{-- Echo Listeners --}}
    <script type="module">
        const setupEcho = () => {
            if (window.Echo) {
                window.Echo.channel('queue-updates')
                    .listen('QueueCreated', (e) => {
                        // Play a sound
                        const audio = new Audio('/sounds/ping.mp3');
                        audio.play().catch(err => console.log('Audio blocked by browser'));
                        // Reload to show the new queue
                        setTimeout(() => location.reload(), 500);
                    })
                    .listen('QueueCalled', (e) => {
                        location.reload();
                    })
                    .listen('QueueUpdated', (e) => {
                        location.reload();
                    });
            } else {
                setTimeout(setupEcho, 100);
            }
        };
        setupEcho();
    </script>
</body>
</html>
