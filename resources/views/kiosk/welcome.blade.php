<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome — {{ $siteName }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    
    <style>
        .welcome-page {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: #000;
            cursor: default;
            text-decoration: none !important;
        }
        .btn-touch {
            cursor: pointer !important;
        }
    </style>
</head>
<body class="m-0 p-0 overflow-hidden">
    <div onclick="window.location.href='{{ route('kiosk.index') }}'" class="welcome-page">
        {{-- Background --}}
        <div class="position-absolute w-100 h-100" style="z-index: 1;">
            @if($kioskBackground)
                @php $ext = pathinfo($kioskBackground, PATHINFO_EXTENSION); @endphp
                @if(in_array(strtolower($ext), ['mp4', 'mov', 'ogg', 'qt']))
                    <video class="w-100 h-100" style="object-fit: cover; opacity: 0.5;" autoplay muted loop playsinline>
                        <source src="{{ \Illuminate\Support\Facades\Storage::url($kioskBackground) }}" type="video/mp4">
                    </video>
                @else
                    <div class="w-100 h-100" 
                         style="background: url('{{ \Illuminate\Support\Facades\Storage::url($kioskBackground) }}') no-repeat center center; background-size: cover; opacity: 0.4;">
                    </div>
                @endif
            @else
                <video class="w-100 h-100" style="object-fit: cover; opacity: 0.5;" autoplay muted loop playsinline>
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-modern-city-at-night-with-busy-traffic-4009-large.mp4" type="video/mp4">
                </video>
            @endif
        </div>

        <div class="position-relative text-white px-4" style="z-index: 2;">
            @if($siteLogo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="mb-5 animate__animated animate__fadeInDown" style="max-height: 180px;">
            @endif
            <h1 class="display-3 fw-bold font-outfit mb-2 animate__animated animate__fadeInUp">Welcome to {{ $siteName }}</h1>
            <p class="fs-3 opacity-75 mb-5 animate__animated animate__fadeInUp">Modern & Efficient Queue Management</p>
            
            <div class="mt-5 animate__animated animate__pulse animate__infinite">
                <div class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg border-0 btn-touch" style="font-size: 2rem; color: #1e3a8a;">
                    <i class="bi bi-hand-index-thumb me-2"></i>TOUCH TO BEGIN
                </div>
            </div>
        </div>
        
        <div class="position-absolute bottom-0 start-0 w-100 p-4 text-white text-center opacity-50" style="z-index: 2;">
            {{ now()->format('l, F j, Y — h:i A') }}
        </div>
    </div>
</body>
</html>
