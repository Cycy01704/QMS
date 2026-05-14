<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Queue Ticket — QMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|outfit:700,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="kiosk-screen">
        <div class="kiosk-ticket animate-slide-in">
            <div class="mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
            </div>
            <div class="text-muted mb-2" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 2px;">Your Queue Number</div>
            <div class="ticket-number">{{ $queue->queue_number }}</div>
            <div class="ticket-type">{{ $queue->transaction->name }}</div>
            <div class="ticket-time">
                <i class="bi bi-clock me-1"></i>{{ $queue->created_at->format('h:i A') }} — {{ $queue->queue_date->format('M d, Y') }}
            </div>

            <hr class="my-4">

            <p class="text-muted mb-4" style="font-size: 0.9rem;">
                Please wait for your number to be called.<br>Watch the display screen for updates.
            </p>

            <div class="d-flex gap-2 justify-content-center no-print">
                <button onclick="window.print()" class="btn btn-navy">
                    <i class="bi bi-printer me-1"></i> Print Ticket
                </button>
                <a href="{{ route('kiosk.index') }}" class="btn btn-outline-navy">
                    <i class="bi bi-arrow-left me-1"></i> New Ticket
                </a>
            </div>
        </div>
    </div>
</body>
</html>
