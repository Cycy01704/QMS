<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Queue Display — QMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="m-0 p-0" style="background-color: #ffffff;">
    <div class="display-screen d-flex flex-column bg-white" x-data="displayScreen()" x-init="init()" style="height: 100vh; overflow: hidden; font-family: 'Outfit', sans-serif; color: #1e3a8a;">
        {{-- Header --}}
        <div class="display-header flex-shrink-0 d-flex justify-content-between align-items-center" style="background: #1e3a8a; padding: 1rem 2rem; color: #ffffff; border-bottom: none;">
            <div class="display-title d-flex align-items-center">
                @if($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="me-3" style="max-height: 80px;">
                @else
                    <i class="bi bi-grid-3x3-gap-fill me-3 fs-2"></i>
                @endif
                <div class="fw-bold fs-3" style="letter-spacing: 1px;">{{ strtoupper($siteName) }}</div>
            </div>
            <div class="display-clock fs-3 fw-medium d-flex align-items-center">
                <div id="audio-status" class="me-3 fs-5 opacity-75" style="cursor: pointer;" onclick="activateAudio()">
                    <i class="bi bi-volume-mute-fill text-danger" id="audio-icon"></i>
                    <span class="ms-1 small text-uppercase fw-bold" id="audio-text">Audio Disabled (Click to Enable)</span>
                </div>
                <div x-text="currentTime"></div>
            </div>
        </div>

        <div class="d-flex flex-grow-1 overflow-hidden">
            {{-- Queues Column (40%) --}}
            <div class="p-4 d-flex flex-column border-end bg-white" style="width: 40%; height: 100%;">
                <div class="row g-3 flex-grow-1 align-content-start overflow-hidden">
                    <template x-for="windowObj in windows" :key="windowObj.id">
                        <div class="col-12">
                            <div class="display-window-card shadow-sm" 
                                 :class="servingQueues[windowObj.id] ? 'bg-danger' : 'bg-primary'" 
                                 style="padding: 1rem 1.5rem; border-radius: 16px; transition: all 0.3s ease; border: none; color: #ffffff; background-color: #1e3a8a !important;">
                                
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="window-name fw-bold fs-5 text-uppercase" x-text="windowObj.name" style="color: rgba(255,255,255,0.7); letter-spacing: 0.5px;"></div>
                                    <div class="window-status m-0">
                                        <template x-if="servingQueues[windowObj.id]">
                                            <span class="badge bg-white text-danger rounded-pill px-3 py-1">NOW SERVING</span>
                                        </template>
                                        <template x-if="!servingQueues[windowObj.id]">
                                            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-3 py-1">AVAILABLE</span>
                                        </template>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center justify-content-between">
                                    <template x-if="servingQueues[windowObj.id]">
                                        <div class="window-queue-number fw-bold" x-text="servingQueues[windowObj.id].queue_number" 
                                             style="font-size: 4.5rem; line-height: 1; color: #ffffff;"></div>
                                    </template>
                                    <template x-if="!servingQueues[windowObj.id]">
                                        <div class="window-queue-number fw-bold opacity-25" style="font-size: 4.5rem; line-height: 1; color: #ffffff;">—</div>
                                    </template>
                                    
                                    <template x-if="servingQueues[windowObj.id] && servingQueues[windowObj.id].transaction">
                                        <div class="fw-medium text-end opacity-75" style="font-size: 1.1rem;" x-text="servingQueues[windowObj.id].transaction.name"></div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Upcoming Queues (Compact Navy Style) --}}
                <template x-if="upcomingQueues.length > 0">
                    <div class="display-upcoming mt-4 pt-4 border-top">
                        <div class="upcoming-title fw-bold text-uppercase mb-3" style="font-size: 0.9rem; letter-spacing: 1.5px; color: #64748b;">
                            <i class="bi bi-people-fill me-2"></i>Upcoming
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <template x-for="queue in upcomingQueues" :key="queue.id">
                                <div class="upcoming-item py-2 px-3 bg-primary text-white border-0 rounded shadow-sm d-flex flex-column" style="background-color: #1e3a8a !important; min-width: 120px;">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="upcoming-number fw-bold" x-text="queue.queue_number"></span>
                                        <template x-if="queue.is_transferred">
                                            <span class="badge bg-info text-white" style="font-size: 0.6rem;">TRANSFER</span>
                                        </template>
                                    </div>
                                    <span class="upcoming-type small opacity-75" x-text="queue.transaction ? (queue.transaction.name.length > 12 ? queue.transaction.name.substring(0,12)+'...' : queue.transaction.name) : '—'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Video Advertisements Column (60%) --}}
            <div class="bg-black d-flex flex-column" style="width: 60%;">
                <div class="flex-grow-1 d-flex align-items-center justify-content-center overflow-hidden bg-black">
                    <video class="w-100 h-100 shadow-lg" style="object-fit: contain; background: #000;" autoplay muted loop>
                        @if($displayVideo)
                            <source src="{{ \Illuminate\Support\Facades\Storage::url($displayVideo) }}" type="video/mp4">
                        @else
                            <source src="https://assets.mixkit.co/videos/preview/mixkit-modern-city-at-night-with-busy-traffic-4009-large.mp4" type="video/mp4">
                        @endif
                        Your browser does not support the video tag.
                    </video>
                </div>
                {{-- Ad Overlay / Ticker --}}
                <div class="bg-dark p-2 text-white border-top border-secondary border-opacity-50">
                    <div class="d-flex align-items-center">
                        <div class="badge bg-danger me-3 px-3 py-1" style="font-size: 0.8rem;">ANNOUNCEMENT</div>
                        <marquee behavior="scroll" direction="left" class="fs-4 font-outfit">
                            <template x-for="(ticker, index) in tickers" :key="index">
                                <span>
                                    <span x-text="ticker"></span>
                                    <span class="mx-4 opacity-50">•</span>
                                </span>
                            </template>
                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let audioEnabled = false;

        function activateAudio() {
            audioEnabled = true;
            document.getElementById('audio-icon').className = 'bi bi-volume-up-fill text-success';
            document.getElementById('audio-text').innerText = 'Audio Active';
            document.getElementById('audio-status').style.opacity = '1';
            
            // Initial test to wake up the engine
            const test = new SpeechSynthesisUtterance("Audio system activated");
            test.volume = 0; // Silent test
            window.speechSynthesis.speak(test);
        }

        function displayScreen() {
            return {
                currentTime: '',
                windows: @json($windows),
                servingQueues: @json($servingQueues),
                upcomingQueues: @json($upcomingQueues),
                tickers: @json($tickers),
                
                init() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);

                    const setupEcho = () => {
                        if (window.Echo && !window.echoInitialized) {
                            window.echoInitialized = true;
                            window.Echo.channel('queue-display')
                                .listen('QueueCalled', (e) => {
                                    // Speak the announcement
                                    if ('speechSynthesis' in window) {
                                        console.log('Calling queue:', e.ticket.queue_number);
                                        const text = `Queue number ${e.ticket.queue_number}, please proceed to ${e.ticket.window.name}`;
                                        
                                        const speak = (count) => {
                                            if (count <= 0) return;
                                            const utterance = new SpeechSynthesisUtterance(text);
                                            utterance.onend = () => speak(count - 1);
                                            window.speechSynthesis.speak(utterance);
                                        };

                                        speak(2);
                                    }
                                    this.fetchData();
                                })
                                .listen('QueueUpdated', (e) => {
                                    this.fetchData();
                                });
                        } else {
                            setTimeout(setupEcho, 100);
                        }
                    };
                    setupEcho();
                },
                updateClock() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    });
                },
                fetchData() {
                    fetch('/display/data')
                        .then(res => res.json())
                        .then(data => {
                            this.windows = data.windows;
                            this.servingQueues = data.serving;
                            this.upcomingQueues = data.upcoming;
                            if (data.tickers) this.tickers = data.tickers;
                        })
                        .catch(err => console.error('Failed to fetch display data', err));
                }
            };
        }
    </script>
</body>
</html>
