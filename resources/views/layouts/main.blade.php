<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cinemora') — Bioskop Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #0d0d0d; color: #f0f0f0; }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; color: #e50914 !important; }
        .navbar { background: #141414 !important; border-bottom: 1px solid #222; }
        .card-movie { background: #1a1a1a; border: none; transition: transform .2s; cursor: pointer; }
        .card-movie:hover { transform: scale(1.04); }
        .card-movie img { height: 300px; object-fit: cover; }
        .badge-genre { background: #e50914; font-size: .7rem; }
        .btn-primary { background: #e50914; border-color: #e50914; }
        .btn-primary:hover { background: #b0060f; border-color: #b0060f; }
        .btn-outline-primary { color: #e50914; border-color: #e50914; }
        .btn-outline-primary:hover { background: #e50914; color: #fff; }
        .section-title { font-weight: 700; font-size: 1.4rem; border-left: 4px solid #e50914; padding-left: .75rem; }
        .hero { background-size: cover; background-position: center; min-height: 500px; position: relative; }
        .hero-overlay { background: linear-gradient(to right, rgba(0,0,0,.9) 40%, transparent); }
        .seat-btn { width: 38px; height: 38px; font-size: .7rem; padding: 0; }
        .seat-available { background: #1a1a1a; border-color: #444; color: #fff; }
        .seat-booked { background: #555; border-color: #555; color: #888; cursor: not-allowed; }
        .seat-selected { background: #e50914; border-color: #e50914; color: #fff; }
        footer { background: #141414; border-top: 1px solid #222; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🎬 Cinemora</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Film</a>
                </li>
            </ul>
            <form class="d-flex me-3" action="{{ route('movies.search') }}" method="GET">
                <input class="form-control form-control-sm bg-dark text-white border-secondary me-2"
                       type="search" name="q" placeholder="Cari film..."
                       value="{{ request('q') }}">
                <button class="btn btn-sm btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <ul class="navbar-nav">
                @auth
                    @if(auth()->user()->isManager() === false && auth()->user()->isAdmin() === false)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('booking.history') }}">
                                <i class="bi bi-ticket-perforated"></i> Tiket
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                            @endif
                            @if(auth()->user()->isManager())
                                <li><a class="dropdown-item" href="{{ route('manager.dashboard') }}">Manager Panel</a></li>
                            @endif
                            @if(auth()->user()->isPetugas())
                                <li><a class="dropdown-item" href="{{ route('petugas.dashboard') }}">Petugas Panel</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm ms-2" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="py-4 mt-5">
    <div class="container text-center text-secondary">
        <small>&copy; {{ date('Y') }} Cinemora. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
