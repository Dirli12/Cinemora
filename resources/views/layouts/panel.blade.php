<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Cinemora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #0f0f0f; color: #f0f0f0; }
        .sidebar { width: 240px; min-height: 100vh; background: #141414; border-right: 1px solid #222; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { font-weight: 800; color: #e50914; font-size: 1.3rem; padding: 1.2rem 1.5rem; border-bottom: 1px solid #222; }
        .sidebar .nav-link { color: #aaa; padding: .6rem 1.5rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #1f1f1f; border-left: 3px solid #e50914; }
        .sidebar .nav-section { color: #555; font-size: .7rem; text-transform: uppercase; padding: .8rem 1.5rem .3rem; letter-spacing: 1px; }
        .main-content { margin-left: 240px; padding: 2rem; }
        .topbar { background: #141414; border-bottom: 1px solid #222; padding: .75rem 2rem; margin-left: 240px; position: sticky; top: 0; z-index: 99; }
        .stat-card { background: #1a1a1a; border: 1px solid #222; border-radius: 12px; }
        .table-dark { --bs-table-bg: #1a1a1a; --bs-table-border-color: #2a2a2a; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">🎬 Cinemora</div>
    <nav class="nav flex-column mt-2">
        @if(auth()->user()->isPetugas() || auth()->user()->isAdmin())
        <span class="nav-section">Petugas</span>
        <a class="nav-link {{ request()->routeIs('petugas.*') ? 'active' : '' }}"
           href="{{ route('petugas.dashboard') }}">
            <i class="bi bi-check2-circle me-2"></i> Validasi Booking
        </a>
        @endif

        @if(auth()->user()->isManager() || auth()->user()->isAdmin())
        <span class="nav-section">Manager</span>
        <a class="nav-link {{ request()->routeIs('manager.*') ? 'active' : '' }}"
           href="{{ route('manager.dashboard') }}">
            <i class="bi bi-bar-chart me-2"></i> Statistik
        </a>
        @endif

        <span class="nav-section">Lainnya</span>
        <a class="nav-link" href="{{ route('home') }}">
            <i class="bi bi-globe me-2"></i> Website
        </a>
        @if(auth()->user()->isAdmin())
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-shield me-2"></i> Admin Panel
        </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </nav>
</div>

<div class="topbar d-flex justify-content-between align-items-center">
    <h6 class="mb-0">@yield('title')</h6>
    <span class="text-secondary small">
        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
        <span class="badge bg-secondary ms-1">{{ ucfirst(auth()->user()->role) }}</span>
    </span>
</div>

<div class="main-content">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
