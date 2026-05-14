<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — {{ $siteName }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(-45deg, #0f172a, #1e3a8a, #dc3545, #991b1b);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .login-card {
            background: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 1000px;
            overflow: hidden;
            display: flex;
            animation: fadeIn 0.8s ease-out;
        }
        .login-info {
            background: rgba(30, 58, 138, 0.85);
            width: 50%;
            padding: 4rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            backdrop-filter: blur(5px);
        }
        .login-form-side {
            width: 50%;
            padding: 4rem;
            background: white;
            color: #1e3a8a;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #1e3a8a !important;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
            border-color: #1e3a8a;
            background: white;
        }
        .btn-login {
            background: #1e3a8a;
            color: white;
            padding: 0.8rem;
            border-radius: 0.75rem;
            font-weight: 700;
            transition: all 0.2s;
            border: none;
        }
        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(30, 58, 138, 0.3);
            color: white;
        }
        .text-muted {
            color: #64748b !important;
        }
        .form-label {
            color: #475569 !important;
        }
        .text-primary, .text-decoration-none {
            color: #1e3a8a !important;
        }
        h3.text-dark {
            color: #1e3a8a !important;
        }
        @media (max-width: 768px) {
            .login-info { display: none; }
            .login-form-side { width: 100%; padding: 3rem 2rem; }
            .login-card { max-width: 450px; border-radius: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        {{-- Info Side --}}
        <div class="login-info">
            <div class="mb-5">
                @if($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" style="max-height: 80px; filter: brightness(0) invert(1);">
                @endif
                <h1 class="display-4 fw-bold font-outfit mt-3">{{ $siteName }}</h1>
            </div>
            <h2 class="fw-light mb-4">Streamline your <br><span class="fw-bold text-info">service experience.</span></h2>
            <p class="opacity-75 lead">The ultimate Queue Management solution for modern organizations.</p>
            
            <div class="mt-auto d-flex gap-4 small opacity-50">
                <span>&copy; {{ date('Y') }} {{ $siteName }}</span>
                <span>V1.0.0</span>
            </div>
        </div>

        {{-- Form Side --}}
        <div class="login-form-side">
            <div class="mb-5 d-md-none text-center">
                <h2 class="fw-bold font-outfit text-primary">{{ $siteName }}</h2>
            </div>
            
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Welcome back!</h3>
                <p class="text-muted">Please enter your credentials to login.</p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email Address --}}
                <div class="mb-3">
                    <label class="form-label text-uppercase small fw-bold text-muted">Email Address</label>
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                               class="form-control ps-5 @error('email') is-invalid @enderror" placeholder="name@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label text-uppercase small fw-bold text-muted">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">Forgot?</a>
                        @endif
                    </div>
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" required 
                               class="form-control ps-5 @error('password') is-invalid @enderror" placeholder="••••••••">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="mb-4 d-flex align-items-center">
                    <input type="checkbox" name="remember" id="remember_me" class="form-check-input me-2">
                    <label for="remember_me" class="small text-muted">Stay logged in for 30 days</label>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-4">
                    Sign In to Portal
                </button>
            </form>

            <div class="text-center text-muted small">
                Authorized access only. 
            </div>
        </div>
    </div>
</body>
</html>
