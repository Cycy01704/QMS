<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services — {{ $siteName }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <!-- Hidden Printing Iframe -->
    <iframe id="printFrame" style="position: absolute; width: 0; height: 0; border: 0; visibility: hidden;"></iframe>

    <style>
        .kiosk-btn {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        .kiosk-btn:active {
            transform: scale(0.95);
            background-color: #f8f9fa !important;
        }
    </style>
</head>
<body class="bg-light m-0 p-0 overflow-hidden">
    {{-- SERVICE SELECTION --}}
    <div id="services-page" class="vh-100 d-flex flex-column">
        <div class="p-4 shadow-sm d-flex justify-content-between align-items-center" style="background-color: #1e3a8a;">
            <div class="d-flex align-items-center">
                @if($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="me-3" style="max-height: 50px;">
                @endif
                <h4 class="fw-bold m-0 text-white">{{ $siteName }}</h4>
            </div>
            <a href="{{ route('kiosk.welcome') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                <i class="bi bi-arrow-left me-2"></i>BACK
            </a>
        </div>

        <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center px-4">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold font-outfit" style="color: #1e3a8a;">How can we help you?</h2>
                <p class="fs-4 text-muted">Please select the service you wish to avail</p>
            </div>

            <div class="container" style="max-width: 1000px;">
                <div class="row g-4 justify-content-center">
                    @foreach($transactions as $transaction)
                    <div class="col-md-6 col-lg-4">
                        <button type="button" 
                                class="kiosk-btn w-100 h-100 p-4 border-0 shadow-sm rounded-4 bg-white text-center" 
                                onclick="generateTicket({{ $transaction->id }}, '{{ $transaction->name }}')">
                            <div class="mb-3">
                                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle" style="width: 80px; height: 80px;">
                                    <i class="bi bi-{{ $transaction->icon ?? 'tag' }} fs-1" style="color: #1e3a8a;"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-2" style="color: #1e3a8a;">{{ $transaction->name }}</h3>
                            @if($transaction->description)
                                <p class="text-muted small mb-0">{{ $transaction->description }}</p>
                            @endif
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="p-4 text-center text-muted border-top bg-white">
            <i class="bi bi-info-circle me-1"></i> Please tap your selection once.
        </div>
    </div>

    {{-- TICKET GENERATED (MODAL STYLE) --}}
    <div id="ticket-screen" 
         class="flex-column align-items-center justify-content-center text-white animate__animated animate__fadeIn"
         style="z-index: 2000; position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; background-color: #1e3a8a !important;">
        
        <div class="text-center animate__animated animate__zoomIn">
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-white" style="font-size: 8rem;"></i>
            </div>
            <h1 class="display-3 fw-bold mb-3">TICKET GENERATED!</h1>
            <p class="fs-2 mb-5">Please take your ticket and wait for your number to be called.</p>
            
            <div class="bg-white text-dark p-5 rounded-4 shadow-lg mx-auto" style="max-width: 400px;">
                <div class="text-muted text-uppercase fw-bold mb-1" style="letter-spacing: 2px;">Your Number</div>
                <div id="disp-number" class="display-1 fw-bold mb-2" style="color: #1e3a8a;">---</div>
                <div id="disp-service" class="fs-4 fw-bold text-muted">Loading...</div>
                <hr>
                <div id="disp-time" class="small text-muted"></div>
            </div>

            <div class="mt-5 pt-5 opacity-75">
                Returning to home screen in <span id="countdown-text">5</span>...
            </div>
        </div>
    </div>

    <script>
        function generateTicket(id, name) {
            document.getElementById('disp-service').innerText = name;
            document.getElementById('disp-number').innerText = '...';
            document.getElementById('disp-time').innerText = new Date().toLocaleTimeString();

            const formData = new FormData();
            formData.append('transaction_id', id);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("kiosk.store") }}', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('disp-number').innerText = data.queue_number;
                    document.getElementById('disp-service').innerText = data.transaction_name;
                    
                    // Trigger Print via Hidden Iframe (with cache buster)
                    const printUrl = "{{ url('/kiosk/print') }}/" + data.queue_id + "?t=" + new Date().getTime();
                    const iframe = document.getElementById('printFrame');
                    
                    iframe.onload = function() {
                        setTimeout(() => {
                            try {
                                iframe.contentWindow.focus();
                                iframe.contentWindow.print();
                            } catch (e) {
                                console.error('Print failed:', e);
                            }
                        }, 200);
                    };
                    iframe.src = printUrl;

                    document.getElementById('ticket-screen').style.display = 'flex';
                    
                    let count = 5;
                    const countEl = document.getElementById('countdown-text');
                    const timer = setInterval(() => {
                        count--;
                        countEl.innerText = count;
                        if (count <= 0) {
                            clearInterval(timer);
                            window.location.href = "{{ route('kiosk.welcome') }}";
                        }
                    }, 1000);
                }
            })
            .catch(err => {
                console.error(err);
                Toastify({
                    text: "Connection Error. Please try again.",
                    duration: 5000,
                    gravity: "bottom",
                    position: "center",
                    style: { background: "#dc3545", marginBottom: "80px" }
                }).showToast();
            });
        }

        // ── Inactivity Redirect ──────────────────────
        (function() {
            let timeout;
            const idleTime = 30000; // 30 seconds

            function resetTimer() {
                clearTimeout(timeout);
                // Only set timer if the ticket success screen is NOT visible
                if (document.getElementById('ticket-screen').style.display !== 'flex') {
                    timeout = setTimeout(goToWelcome, idleTime);
                }
            }

            function goToWelcome() {
                window.location.href = "{{ route('kiosk.welcome') }}";
            }

            // Events that count as activity
            ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(name => {
                document.addEventListener(name, resetTimer, true);
            });

            resetTimer();
        })();
    </script>

    {{-- Toastify Notifications --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</body>
</html>
