<!DOCTYPE html>
<html>
<head>
    <title>Print Ticket</title>
    <style>
        @page {
            margin: 0;
            size: {{ $paperWidth }}mm {{ $paperHeight }}mm;
        }
        html, body {
            font-family: 'Inter', 'Outfit', sans-serif;
            margin: 0 !important;
            padding: 0 !important;
            width: {{ $paperWidth }}mm !important;
            height: {{ $paperHeight }}mm !important;
            background: #fff;
            overflow: hidden;
        }
        body {
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            text-align: center !important;
        }
        .ticket-container {
            width: 100% !important;
            margin: 0 auto !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 2mm !important;
            box-sizing: border-box !important;
        }
        .header {
            width: 100%;
            font-size: 14px; /* Reduced for 35mm */
            font-weight: 800;
            margin-bottom: 2px;
            color: #333;
            line-height: 1.2;
        }
        .divider {
            width: 100%;
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .service-label {
            width: 100%;
            font-size: 10px; /* Reduced for 35mm */
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .number {
            width: 100%;
            font-size: 36px; /* Reduced for 35mm */
            font-weight: 900;
            margin: 2px 0;
            line-height: 1;
        }
        .service {
            width: 100%;
            font-size: 12px; /* Reduced for 35mm */
            font-weight: bold;
            margin-bottom: 5px;
        }
        .footer {
            font-size: 9px; /* Reduced for 35mm */
            margin-top: 5px;
            line-height: 1.2;
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        @if($siteLogo)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" style="max-width: 25mm; max-height: 15mm; margin-bottom: 2mm;">
        @endif
        <div class="header">{{ $siteName }}</div>
        <div class="divider"></div>
        <div class="service-label">YOUR NUMBER</div>
        <div class="number">{{ $queue->queue_number }}</div>
        <div class="service">{{ $queue->transaction->name }}</div>
        <div class="divider"></div>
        <div class="footer">
            {{ $queue->created_at->format('F j, Y h:i A') }}<br>
            Thank you for waiting!
        </div>
    </div>
</body>
</html>
