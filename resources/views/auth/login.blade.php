<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - EasyQCM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg1: #07031a;
            --bg2: #1c0b45;
            --card: rgba(255, 255, 255, .06);
            --card-border: rgba(167, 92, 255, .35);
            --input-bg: rgba(255, 255, 255, .05);
            --input-border: rgba(167, 92, 255, .35);
            --text: #ffffff;
            --muted: #b9a8e8;
            --accent: #c026ff;
            --grad: linear-gradient(90deg, #7c3aed, #ff00cc);
            --danger: #ff6b8a;
        }
        [data-theme="light"] {
            --bg1: #f6f0ff;
            --bg2: #e4d4ff;
            --card: rgba(255, 255, 255, .75);
            --card-border: rgba(124, 58, 237, .3);
            --input-bg: #ffffff;
            --input-border: rgba(124, 58, 237, .3);
            --text: #1e0a45;
            --muted: #6b4fb0;
            --accent: #9d1fe0;
            --danger: #d6264e;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: "Poppins", "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 80% 15%, rgba(124, 58, 237, .35), transparent 45%),
                radial-gradient(circle at 10% 90%, rgba(255, 0, 204, .18), transparent 45%),
                linear-gradient(160deg, var(--bg1), var(--bg2));
            background-attachment: fixed;
            overflow-x: hidden;
            position: relative;
        }

        /* Vagues décoratives */
        .waves {
            position: fixed;
            left: 0; right: 0; bottom: 0;
            width: 100%;
            height: 220px;
            pointer-events: none;
            z-index: 0;
        }

        /* Barre du haut */
        .topbar {
            position: relative;
            z-index: 2;
            max-width: 1100px;
            margin: 0 auto;
            padding: 1.5rem 1.5rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: 1.6rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--text);
        }
        .logo span { color: var(--accent); }
        .logo svg { width: 42px; height: 42px; }

        /* Toggle thème */
        .theme-toggle {
            display: flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .5rem .35rem .8rem;
            border-radius: 999px;
            border: 1px solid var(--card-border);
            background: var(--card);
            color: var(--text);
            cursor: pointer;
            backdrop-filter: blur(8px);
        }
        .theme-toggle .check {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: var(--grad);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-toggle svg { width: 18px; height: 18px; }
        .icon-sun { display: none; }
        [data-theme="light"] .icon-sun { display: block; }
        [data-theme="light"] .icon-moon { display: none; }

        /* Contenu */
        .wrap {
            position: relative;
            z-index: 2;
            max-width: 460px;
            margin: 0 auto;
            padding: 1rem 1.25rem 2rem;
        }

        .hero { text-align: center; margin-bottom: -10px; }
        .hero svg { width: 250px; max-width: 70%; filter: drop-shadow(0 12px 30px rgba(124, 58, 237, .55)); }

        /* Carte login */
        .login-box {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 2rem 1.75rem;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 20px 60px rgba(60, 10, 140, .35);
        }

        .field { margin-bottom: 1.1rem; }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 16px;
            transition: .2s;
        }
        .input-wrap:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(192, 38, 255, .25);
        }
        .input-wrap.invalid { border-color: var(--danger); }
        .input-wrap .icon {
            width: 24px; height: 24px;
            margin: 0 .9rem 0 1.1rem;
            color: var(--muted);
            flex-shrink: 0;
        }
        .input-wrap input {
            flex: 1;
            width: 100%;
            background: transparent;
            border: 0;
            outline: 0;
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            padding: 1.05rem 0;
        }
        .input-wrap input::placeholder { color: var(--muted); }
        .toggle-eye {
            background: none;
            border: 0;
            cursor: pointer;
            color: var(--muted);
            padding: 0 1.1rem;
            display: flex;
        }
        .toggle-eye svg { width: 24px; height: 24px; }
        .error-msg { color: var(--danger); font-size: .85rem; margin-top: .35rem; padding-left: .5rem; }

        .btn-login {
            width: 100%;
            margin-top: .4rem;
            padding: 1rem;
            border: 0;
            border-radius: 18px;
            background: var(--grad);
            color: #fff;
            font-family: inherit;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            box-shadow: 0 10px 30px rgba(255, 0, 204, .35);
            transition: transform .15s, box-shadow .15s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(255, 0, 204, .5); }
        .btn-login:disabled { opacity: .7; cursor: wait; transform: none; }
        .btn-login svg { width: 22px; height: 22px; }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.4rem 0 1rem;
            color: var(--muted);
        }
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--card-border);
        }

        .signup { text-align: center; font-size: .95rem; }
        .signup a { color: #ff4de0; font-weight: 600; text-decoration: underline; margin-left: .3rem; }
        [data-theme="light"] .signup a { color: #b5179e; }

        /* Pied de page */
        .tagline {
            margin-top: 2rem;
            text-align: center;
            font-style: italic;
            color: var(--accent);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .5rem;
        }
        .tagline svg { width: 36px; height: 36px; }

        @media (max-width: 480px) {
            .login-box { padding: 1.5rem 1.15rem; border-radius: 24px; }
            .logo { font-size: 1.35rem; }
            .logo svg { width: 36px; height: 36px; }
        }

        /* Spinner du bouton */
        .spin {
            width: 20px; height: 20px;
            border: 3px solid rgba(255, 255, 255, .4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .mode-tag {
           text-align: center;
           margin-bottom: 1rem;
           font-weight: 600;
           color: var(--accent);
       }
       .reg-only { display: none; }
    </style>
</head>
<body>

    {{-- Vagues décoratives --}}
    <svg class="waves" viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,140 C300,40 600,240 900,150 C1100,90 1300,60 1440,110 L1440,220 L0,220 Z"
              fill="rgba(124,58,237,.18)"/>
        <path d="M0,170 C350,90 700,230 1000,170 C1200,130 1350,120 1440,150"
              fill="none" stroke="#c026ff" stroke-width="2" opacity=".6"/>
        <path d="M0,195 C300,150 650,230 950,190 C1150,165 1320,160 1440,180"
              fill="none" stroke="#7c3aed" stroke-width="2" opacity=".5"/>
    </svg>

    {{-- Barre du haut --}}
    <header class="topbar">
        <a href="/login" class="logo">
            <svg viewBox="0 0 64 64" fill="none">
                <polygon points="32,8 60,22 32,36 4,22" fill="#a855f7"/>
                <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#7c3aed"/>
                <line x1="56" y1="24" x2="56" y2="42" stroke="#fbbf24" stroke-width="3"/>
                <circle cx="56" cy="45" r="3.5" fill="#fbbf24"/>
            </svg>
            Easy<span>QCM</span>
        </a>

        
    </header>

    <main class="wrap">

        {{-- Illustration : toque + livres --}}
        <div class="hero">
            <svg viewBox="0 0 300 220" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="bookG" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#5b21b6"/>
                        <stop offset="1" stop-color="#7c3aed"/>
                    </linearGradient>
                </defs>
                {{-- Livres --}}
                <rect x="38" y="160" width="224" height="30" rx="6" fill="url(#bookG)"/>
                <rect x="48" y="170" width="204" height="10" rx="3" fill="#ddd6fe" opacity=".85"/>
                <rect x="55" y="132" width="190" height="28" rx="6" fill="#6d28d9"/>
                <rect x="64" y="141" width="172" height="9" rx="3" fill="#ddd6fe" opacity=".8"/>
                <rect x="72" y="106" width="158" height="26" rx="6" fill="url(#bookG)"/>
                <rect x="80" y="114" width="142" height="8" rx="3" fill="#ddd6fe" opacity=".75"/>
                {{-- Toque --}}
                <path d="M105 70 v28 q45 22 90 0 v-28 z" fill="#2e1065"/>
                <polygon points="150,18 262,58 150,92 38,58" fill="#1e1b4b" stroke="#8b5cf6" stroke-width="2"/>
                <circle cx="150" cy="56" r="5" fill="#4c1d95"/>
                {{-- Gland --}}
                <path d="M150 56 Q232 62 240 78" fill="none" stroke="#fbbf24" stroke-width="3"/>
                <rect x="236" y="78" width="8" height="26" rx="3" fill="#f59e0b"/>
            </svg>
        </div>

        {{-- Formulaire --}}
        <div class="login-box">
            <form method="POST"
      action="{{ request()->is('admin/*') ? '/admin/login' : '/login' }}"
      id="loginForm">
    @csrf
    @if(request()->is('admin/*'))
    <div style="text-align:center;margin-bottom:1rem;font-weight:600;color:var(--accent)">
        Espace administrateur
    </div>
@endif

    

    {{-- Nom (inscription uniquement) --}}
    <div class="field reg-only">
        <div class="input-wrap">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/>
            </svg>
            <input type="text" name="name" placeholder="Nom complet">
        </div>
    </div>

                {{-- Email --}}
                <div class="field">
                    <div class="input-wrap @error('email') invalid @enderror">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 7l9 6 9-6"/>
                        </svg>
                        <input type="email" name="email" placeholder="Email académique"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="field">
                    <div class="input-wrap @error('password') invalid @enderror">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
                            <rect x="5" y="11" width="14" height="10" rx="2"/>
                            <path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                            <circle cx="12" cy="16" r="1.2" fill="currentColor"/>
                        </svg>
                        <input type="password" name="password" id="password" placeholder="Mot de passe" required>
                        <button type="button" class="toggle-eye" id="toggleEye" aria-label="Afficher le mot de passe">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>
                 {{-- Confirmation (inscription uniquement) --}}
<div class="field reg-only">
    <div class="input-wrap">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
            <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
        </svg>
        <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe">
    </div>
</div>
                <button type="submit" class="btn-login" id="loginBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/>
                        <path d="M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    <span id="btnText">SE CONNECTER</span>
                </button>
            </form>

            <div class="divider">Ou</div>

            @if(empty($admin))
@unless(request()->is('admin/*'))
<p class="signup">
    Vous n'avez pas de compte ?
    <a href="#">S'inscrire</a>
</p>
@endunless
    <span id="modeQuestion">Vous n'avez pas de compte ?</span>
    <a href="#" id="toggleMode">S'inscrire</a>
</p>
@endif
        </div>

        {{-- Slogan --}}
        <div class="tagline">
            <svg viewBox="0 0 64 64" fill="none">
                <polygon points="32,8 60,22 32,36 4,22" fill="#a855f7"/>
                <path d="M16 30 v14 c0 5 7 9 16 9 s16 -4 16 -9 V30 L32 40 Z" fill="#7c3aed"/>
            </svg>
            <div>Apprendre &nbsp;•&nbsp; Réviser &nbsp;•&nbsp; Réussir</div>
        </div>
    </main>

    <script>
        

        // Afficher / masquer le mot de passe
        const pwd = document.getElementById('password');
        document.getElementById('toggleEye').addEventListener('click', () => {
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        });

        // Loading sur le bouton
        document.getElementById('loginForm').addEventListener('submit', () => {
            const btn = document.getElementById('loginBtn');
            setTimeout(() => {
                btn.disabled = true;
                btn.innerHTML = '<span class="spin"></span><span>Connexion...</span>';
            }, 0);
        });
        // Basculer Connexion <-> Inscription
const toggleMode = document.getElementById('toggleMode');
if (toggleMode) {
    const formEl = document.getElementById('loginForm');
    let register = false;
    toggleMode.addEventListener('click', e => {
        e.preventDefault();
        register = !register;
        document.querySelectorAll('.reg-only').forEach(el => el.style.display = register ? 'block' : 'none');
        document.querySelectorAll('.reg-only input').forEach(i => i.required = register);
        formEl.action = register ? '/register' : formEl.dataset.loginAction;
        document.getElementById('btnText').textContent = register ? "S'INSCRIRE" : 'SE CONNECTER';
        document.getElementById('modeQuestion').textContent = register ? 'Vous avez déjà un compte ?' : "Vous n'avez pas de compte ?";
        toggleMode.textContent = register ? 'Se connecter' : "S'inscrire";
    });
}
    </script>
    </body>
    </html>