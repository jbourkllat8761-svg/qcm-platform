<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EasyQCM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-qcm">
    <div class="container-fluid px-4">
        <a class="brand" href="#">
            <svg viewBox="0 0 64 64" fill="none">
                <polygon points="32,8 60,22 32,36 4,22" fill="#a855f7"/>
                <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#7c3aed"/>
                <line x1="56" y1="24" x2="56" y2="42" stroke="#fbbf24" stroke-width="3"/>
                <circle cx="56" cy="45" r="3.5" fill="#fbbf24"/>
            </svg>
            Easy<span>QCM</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto gap-1">
                @yield('nav-links')
            </ul>

            <div class="dropdown">
                <button class="user-menu dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="avatar"><i class="bi bi-person-fill"></i></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="/logout" data-no-loading>
                            @csrf
                            <button class="dropdown-item">
                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="footer-qcm text-center">
    <div class="footer-line">
        <span></span>
        <div>
            <svg width="24" height="24" viewBox="0 0 64 64" fill="none">
                <polygon points="32,8 60,22 32,36 4,22" fill="#7c3aed"/>
                <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#5b21b6"/>
            </svg>
            EasyQCM &copy; {{ date('Y') }}
        </div>
        <span></span>
    </div>
    <div class="tagline-f">Apprendre &bull; Réviser &bull; Réussir</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@include('partials.loading')
</body>
</html>