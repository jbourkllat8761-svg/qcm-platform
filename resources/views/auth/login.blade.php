<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - EasyQCM</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --teal: #2dd4bf;
            --text: #e8fffb;
            --muted: #8fb7b0;
            --line: rgba(45, 212, 191, .28);
            --danger: #f87171;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

      body {
    min-height: 100vh;
    font-family: "Poppins", "Segoe UI", sans-serif;
    color: var(--text);
    background: #031311 url('{{ asset('images/bg-waves.jpg') }}') center / cover fixed;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.5rem;
}

        .shell {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 2rem;
            align-items: center;
        }

        /* Côté marque */
        .brand-side .logo { width: min(430px, 100%); display: block; }
        .brand-side h2 {
            margin: 1.6rem 0 .5rem;
            font-size: 1.6rem;
            font-weight: 600;
            line-height: 1.35;
            max-width: 340px;
        }
        .brand-side .art { width: min(480px, 100%); display: block; margin-left: -20px; }

        /* Carte */
        .card {
            background: rgba(4, 28, 25, .72);
            border: 1px solid var(--line);
            border-radius: 26px;
            padding: 2.3rem 2.1rem;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .45);
        }
        .card h1 { text-align: center; font-size: 1.8rem; font-weight: 700; }
        .card .sub { text-align: center; color: var(--muted); margin: .4rem 0 1.6rem; }
        .mode-tag { text-align: center; margin-bottom: 1rem; font-weight: 600; color: var(--teal); }

        .field { margin-bottom: 1rem; }
        .input-wrap {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, .06);
            border: 1px solid var(--line);
            border-radius: 12px;
            transition: .2s;
        }
        .input-wrap:focus-within {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(45, 212, 191, .2);
        }
        .input-wrap.invalid { border-color: var(--danger); }
        .input-wrap > i { padding: 0 .9rem 0 1.1rem; color: var(--muted); font-size: 1.15rem; }
        .input-wrap input {
            flex: 1;
            min-width: 0;
            background: transparent;
            border: 0;
            outline: 0;
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            padding: .95rem 0;
        }
        .input-wrap input::placeholder { color: var(--muted); }
        .eye {
            background: none;
            border: 0;
            color: var(--muted);
            padding: 0 1.1rem;
            cursor: pointer;
            font-size: 1.15rem;
        }
        .error-msg { color: var(--danger); font-size: .85rem; margin-top: .3rem; padding-left: .4rem; }
        .reg-only { display: none; }

        .btn-main {
            width: 100%;
            margin-top: .5rem;
            padding: .95rem;
            border: 0;
            border-radius: 12px;
            background: var(--teal);
            color: #032622;
            font-family: inherit;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            transition: .15s;
        }
        .btn-main:hover { background: #5eead4; transform: translateY(-1px); }
        .btn-main:disabled { opacity: .7; cursor: wait; transform: none; }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.3rem 0 1rem;
            color: var(--muted);
        }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: var(--line); }

        .social { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
        .social button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .7rem;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, .05);
            color: var(--text);
            font-family: inherit;
            cursor: not-allowed;
            opacity: .85;
        }

        .signup { text-align: center; margin-top: 1.2rem; font-size: .95rem; }
        .signup a { color: var(--teal); font-weight: 600; text-decoration: underline; margin-left: .3rem; }

        .spin {
            width: 20px; height: 20px;
            border: 3px solid rgba(3, 38, 34, .3);
            border-top-color: #032622;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .brand-side { text-align: center; }
            .brand-side .logo { margin: 0 auto; width: min(320px, 90%); }
            .brand-side h2, .brand-side .art { display: none; }
        }
        .hint { text-align: center; color: var(--muted); font-size: .85rem; margin-top: .9rem; }
        .bg-video {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -2;
}
.bg-overlay {
    position: fixed;
    inset: 0;
    background: linear-gradient(rgba(3, 19, 17, .5), rgba(3, 19, 17, .78));
    z-index: -1;
}
@media (prefers-reduced-motion: reduce) {
    .bg-video { display: none; }
}
    </style>
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline preload="auto"
       poster="{{ asset('images/bg-waves.jpg') }}">
    <source src="{{ asset('videos/login.mp4') }}" type="video/mp4">
</video>
<div class="bg-overlay"></div>
<div class="shell">

    {{-- Côté marque --}}
    <div class="brand-side">
        <img class="logo" src="{{ asset('images/logo-full.png') }}" alt="EasyQCM">
        <h2>Boostez vos connaissances avec EasyQCM !</h2>
        <img class="art" src="{{ asset('images/checklist.png') }}" alt="">
    </div>

    {{-- Carte de connexion --}}
    <div class="card">
        <h1>Bienvenue ! 👋</h1>
        <p class="sub">Connectez-vous à votre compte</p>

        @if(request()->is('admin/*'))
            <div class="mode-tag">Espace administrateur</div>
        @endif

        <form method="POST"
              action="{{ request()->is('admin/*') ? '/admin/login' : '/login' }}"
              data-login-action="{{ request()->is('admin/*') ? '/admin/login' : '/login' }}"
              id="loginForm">
            @csrf

            {{-- Nom (inscription uniquement) --}}
            <div class="field reg-only">
                <div class="input-wrap">
                    <i class="bi bi-person"></i>
                    <input type="text" name="name" placeholder="Nom complet">
                </div>
            </div>

            {{-- Email --}}
            <div class="field">
                <div class="input-wrap @error('email') invalid @enderror">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="Ex: j.nom1234@..."
       value="{{ old('email') }}" required autofocus autocomplete="username"
       pattern="[^\s@]+@[^\s@]+"
       title="Entrez votre email académique (ex: j.nom1234@...)">
                </div>
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            {{-- Mot de passe --}}
            <div class="field">
                <div class="input-wrap @error('password') invalid @enderror">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Mot de passe" required>
                    <button type="button" class="eye" id="toggleEye" aria-label="Afficher le mot de passe">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            {{-- Confirmation (inscription uniquement) --}}
            <div class="field reg-only">
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe">
                </div>
            </div>

            <button type="submit" class="btn-main" id="loginBtn">
                <span id="btnText">Se connecter</span> <i class="bi bi-arrow-right"></i>
            </button>
        </form>
        <p class="hint">Utilisez votre email académique pour accéder à votre espace.</p>

        <div class="divider">Ou</div>

        <div class="social">
            <button type="button" disabled title="Bientôt disponible"><i class="bi bi-google"></i> Google</button>
            <button type="button" disabled title="Bientôt disponible"><i class="bi bi-microsoft"></i> Microsoft</button>
        </div>

        @unless(request()->is('admin/*'))
        <p class="signup">
            <span id="modeQuestion">Vous n'avez pas de compte ?</span>
            <a href="#" id="toggleMode">Créer un compte</a>
        </p>
        @endunless
    </div>
</div>

<script>
    const form = document.getElementById('loginForm');

    // Afficher / masquer le mot de passe
    const pwd = document.getElementById('password');
    document.getElementById('toggleEye').addEventListener('click', () => {
        const show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        document.getElementById('eyeIcon').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    // Connexion <-> Inscription
    const toggle = document.getElementById('toggleMode');
    if (toggle) {
        let register = false;
        toggle.addEventListener('click', e => {
            e.preventDefault();
            register = !register;
            document.querySelectorAll('.reg-only').forEach(el => el.style.display = register ? 'block' : 'none');
            document.querySelectorAll('.reg-only input').forEach(i => i.required = register);
            form.action = register ? '/register' : form.dataset.loginAction;
            document.getElementById('btnText').textContent = register ? "S'inscrire" : 'Se connecter';
            document.getElementById('modeQuestion').textContent = register ? 'Vous avez déjà un compte ?' : "Vous n'avez pas de compte ?";
            toggle.textContent = register ? 'Se connecter' : 'Créer un compte';
        });
    }

    // Loading sur le bouton
    form.addEventListener('submit', () => {
        const btn = document.getElementById('loginBtn');
        setTimeout(() => {
            btn.disabled = true;
            btn.innerHTML = '<span class="spin"></span><span>Connexion...</span>';
        }, 0);
    });
</script>
</body>
</html>