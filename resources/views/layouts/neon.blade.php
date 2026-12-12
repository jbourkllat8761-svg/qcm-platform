<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EasyQCM')</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/neon.css') }}">
    @stack('styles')
</head>
<body class="neon-body">

<aside class="n-side">
    <a href="@yield('home', '/etudiant/dashboard')" class="n-brand">
        <img src="{{ asset('images/logo-q.png') }}" alt="EasyQCM">
        Easy<span>QCM</span>
    </a>

    <nav class="n-nav">
        @yield('nav')
    </nav>

    {{-- Profil + déconnexion --}}
    <div class="dropup">
        <button type="button" class="n-profile dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="n-avatar"><i class="bi bi-person-fill"></i></span>
            <div>
                <b>@yield('role', 'Étudiant')</b>
                <small>@yield('role-label', 'Étudiante')</small>
            </div>
            <i class="bi bi-chevron-up ms-auto"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-dark">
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
</aside>

<div class="n-main">
    <header class="n-top">
        <div class="n-search">
            <i class="bi bi-search"></i>
            <input type="text" id="topSearch" placeholder="Rechercher..." autocomplete="off">
        </div>

        {{-- Visible seulement sur téléphone --}}
        <div class="n-top-right">
            <div class="dropdown d-lg-none">
                <button class="n-user dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="n-avatar"><i class="bi bi-person-fill"></i></span>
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
        </div>
    </header>

    <main class="n-content">
        <div id="topNoResult" class="n-alert d-none"
     style="background:rgba(245,166,35,.12);border-color:#f5a623;color:#fbbf24">
    Aucun résultat pour cette recherche.
</div>
        @if(session('success'))
            <div class="n-alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const input = document.getElementById('topSearch');
    if (!input) return;
    const msg = document.getElementById('topNoResult');

    function items() {
        return [...document.querySelectorAll('.n-content .n-row, .n-content .n-table tbody tr')]
            .filter(el => !el.querySelector('.n-empty'));
    }
    function norm(s) {
        return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function run() {
        const term = norm(input.value.trim());
        const list = items();
        let shown = 0;
        list.forEach(el => {
            const ok = !term || norm(el.textContent).includes(term);
            el.classList.toggle('top-hide', !ok);
            if (ok) shown++;
        });
        if (msg) msg.classList.toggle('d-none', !(term && list.length && shown === 0));
    }

    input.addEventListener('input', run);
    input.addEventListener('keydown', e => {
        if (e.key === 'Escape') { input.value = ''; run(); }
    });
})();
</script>
@stack('scripts')
@include('partials.loading')
</body>
</html>