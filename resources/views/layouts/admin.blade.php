<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Cinemora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #0f0f0f; color: #f0f0f0; }
        .sidebar { width: 240px; min-height: 100vh; background: #141414; border-right: 1px solid #222; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { font-weight: 800; color: #e50914; font-size: 1.3rem; padding: 1.2rem 1.5rem; border-bottom: 1px solid #222; }
        .sidebar .nav-link { color: #aaa; padding: .6rem 1.5rem; border-radius: 0; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #1f1f1f; border-left: 3px solid #e50914; }
        .sidebar .nav-section { color: #555; font-size: .7rem; text-transform: uppercase; padding: .8rem 1.5rem .3rem; letter-spacing: 1px; }
        .main-content { margin-left: 240px; padding: 2rem; }
        .topbar { background: #141414; border-bottom: 1px solid #222; padding: .75rem 2rem; margin-left: 240px; position: sticky; top: 0; z-index: 99; }
        .stat-card { background: #1a1a1a; border: 1px solid #222; border-radius: 12px; }
        .stat-card .icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .table-dark { --bs-table-bg: #1a1a1a; --bs-table-border-color: #2a2a2a; }
        .badge-status-pending   { background: #ffc107; color: #000; }
        .badge-status-paid      { background: #0dcaf0; color: #000; }
        .badge-status-confirmed { background: #198754; }
        .badge-status-cancelled { background: #dc3545; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="sidebar-brand">🎬 Cinemora</div>
    <nav class="nav flex-column mt-2">
        <span class="nav-section">Utama</span>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <span class="nav-section">Konten</span>
        <a class="nav-link {{ request()->routeIs('admin.movies*') ? 'active' : '' }}"
           href="{{ route('admin.movies.index') }}">
            <i class="bi bi-film me-2"></i> Film
        </a>
        <a class="nav-link {{ request()->routeIs('admin.schedules*') ? 'active' : '' }}"
           href="{{ route('admin.schedules.index') }}">
            <i class="bi bi-calendar-week me-2"></i> Jadwal
        </a>
        <a class="nav-link {{ request()->routeIs('admin.studios*') ? 'active' : '' }}"
           href="{{ route('admin.studios.index') }}">
            <i class="bi bi-building me-2"></i> Studio
        </a>

        <span class="nav-section">Pengguna</span>
        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
           href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i> Users
        </a>

        <span class="nav-section">Lainnya</span>
        <a class="nav-link" href="{{ route('home') }}">
            <i class="bi bi-globe me-2"></i> Lihat Website
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </nav>
</div>

{{-- Topbar --}}
<div class="topbar d-flex justify-content-between align-items-center">
    <h6 class="mb-0">@yield('title', 'Dashboard')</h6>
    <span class="text-secondary small">
        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
    </span>
</div>

{{-- Content --}}
<div class="main-content">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
