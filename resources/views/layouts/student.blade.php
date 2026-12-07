<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EasyQCM')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    @stack('styles')
</head>
<body class="student-body">

{{-- Sidebar --}}
<aside class="s-sidebar">
    <a href="@yield('home', '/etudiant/dashboard')" class="s-brand">
        <svg viewBox="0 0 64 64" fill="none">
            <polygon points="32,8 60,22 32,36 4,22" fill="#a855f7"/>
            <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#7c3aed"/>
            <line x1="56" y1="24" x2="56" y2="42" stroke="#fbbf24" stroke-width="3"/>
            <circle cx="56" cy="45" r="3.5" fill="#fbbf24"/>
        </svg>
        Easy<span>QCM</span>
    </a>

    <nav class="s-nav">
    @hasSection('nav')
        @yield('nav')
    @else
        <a href="/etudiant/dashboard" class="s-link {{ request()->is('etudiant/dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i> Dashboard
        </a>
        <a href="#" class="s-link"><i class="bi bi-list-ul"></i> Mes QCM</a>
        <a href="#" class="s-link"><i class="bi bi-bar-chart-fill"></i> Résultats</a>
    @endif
</nav>

    <div class="s-side-art">
        <svg viewBox="0 0 300 220" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="sb" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0" stop-color="#5b21b6"/><stop offset="1" stop-color="#7c3aed"/>
                </linearGradient>
            </defs>
            <rect x="38" y="160" width="224" height="30" rx="6" fill="url(#sb)"/>
            <rect x="48" y="170" width="204" height="10" rx="3" fill="#ddd6fe" opacity=".85"/>
            <rect x="55" y="132" width="190" height="28" rx="6" fill="#6d28d9"/>
            <rect x="64" y="141" width="172" height="9" rx="3" fill="#ddd6fe" opacity=".8"/>
            <rect x="72" y="106" width="158" height="26" rx="6" fill="url(#sb)"/>
            <path d="M105 70 v28 q45 22 90 0 v-28 z" fill="#2e1065"/>
            <polygon points="150,18 262,58 150,92 38,58" fill="#1e1b4b" stroke="#8b5cf6" stroke-width="2"/>
            <circle cx="150" cy="56" r="5" fill="#4c1d95"/>
            <path d="M150 56 Q232 62 240 78" fill="none" stroke="#fbbf24" stroke-width="3"/>
            <rect x="236" y="78" width="8" height="26" rx="3" fill="#f59e0b"/>
        </svg>
    </div>
</aside>

{{-- Contenu --}}
<div class="s-main">
    <header class="s-topbar">
        <div class="s-hello"> Bonjour, <b>@yield('role', 'Étudiant')</b> !</div>

        <div class="dropdown">
            <button class="s-user dropdown-toggle" data-bs-toggle="dropdown">
                <span class="s-avatar"><i class="bi bi-person-fill"></i></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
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
    </header>

    <main class="s-content">
        @if(session('success'))
            <div class="s-alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="s-footer">
        <div class="s-footer-line">
            <span></span>
            <div>
                <svg width="22" height="22" viewBox="0 0 64 64" fill="none">
                    <polygon points="32,8 60,22 32,36 4,22" fill="#a855f7"/>
                    <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#7c3aed"/>
                </svg>
                EasyQCM &copy; {{ date('Y') }}
            </div>
            <span></span>
        </div>
        <div class="s-tagline">Apprendre &bull; Réviser &bull; Réussir</div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@include('partials.loading')
</body>
</html>