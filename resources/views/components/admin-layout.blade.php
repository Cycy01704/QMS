<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ isset($siteName) ? $siteName : 'Admin' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900|outfit:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Sidebar --}}
    <aside class="qms-sidebar" id="sidebar">
        <div class="qms-sidebar-brand">
            @if($siteLogo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="img-fluid mb-2" style="max-height: 80px;">
            @else
                <h4 class="text-white">{{ $siteName }}</h4>
            @endif
            <small class="d-block mt-1">Admin Panel</small>
        </div>

        <nav class="qms-sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <div class="nav-section mt-4">Management</div>
            <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Transactions
            </a>
            <a href="{{ route('admin.windows.index') }}" class="nav-link {{ request()->routeIs('admin.windows.*') ? 'active' : '' }}">
                <i class="bi bi-display"></i> Service Windows
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>

            <div class="nav-section mt-4">System</div>
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Reports
            </a>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Audit Logs
            </a>

            <div class="nav-section">Quick Links</div>
            <a href="{{ route('kiosk.index') }}" class="nav-link" target="_blank">
                <i class="bi bi-tablet-fill"></i> Kiosk
            </a>
            <a href="{{ route('display') }}" class="nav-link" target="_blank">
                <i class="bi bi-tv-fill"></i> Display
            </a>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="qms-main">
        {{-- Top Bar --}}
        <div class="qms-topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-dark d-lg-none p-0" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-4"></i>
                </button>
                
                {{-- Brand for Mobile / Topbar --}}
                <div class="d-lg-none fw-bold d-flex align-items-center" style="color: var(--qms-navy);">
                    @if($siteLogo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($siteLogo) }}" alt="Logo" class="me-2" style="max-height: 40px;">
                    @else
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                    @endif
                    {{ $siteName }}
                </div>

                <nav aria-label="breadcrumb" class="mb-0 d-none d-lg-block">
                    <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item fw-bold"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none" style="color: var(--qms-navy);">{{ isset($siteName) ? $siteName : 'Admin' }}</a></li>
                        @if(isset($breadcrumb))
                            <li class="breadcrumb-item active">{{ $breadcrumb }}</li>
                        @endif
                    </ol>
                </nav>
            </div>
            <div class="dropdown">
                <button class="btn btn-link text-dark text-decoration-none dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Content --}}
        <div class="qms-content">
            {{ $slot }}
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
    <script src="{{ asset('js/chart.umd.js') }}"></script>
    @stack('scripts')
</body>
</html>
