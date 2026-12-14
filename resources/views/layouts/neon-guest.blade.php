<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EasyQCM')</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: "Poppins", "Segoe UI", sans-serif;
            color: #e8fffb;
            background:
                linear-gradient(rgba(3, 19, 17, .55), rgba(3, 19, 17, .8)),
                url('{{ asset('images/bg-waves.jpg') }}') center / cover fixed;
        }
        .g-card {
            width: 100%;
            max-width: 460px;
            text-align: center;
            padding: 2.2rem 2rem;
            border-radius: 26px;
            background: rgba(4, 28, 25, .72);
            border: 1px solid rgba(45, 212, 191, .28);
            backdrop-filter: blur(14px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .45);
        }
        .g-logo { width: 220px; max-width: 80%; margin-bottom: 1rem; }
        .g-code { font-size: 5rem; font-weight: 800; line-height: 1; color: #2dd4bf; }
        .g-card h4 { margin: .4rem 0; }
        .g-card p { color: #8fb7b0; margin-bottom: 1.5rem; }
        .g-btn {
            display: inline-block;
            padding: .8rem 1.8rem;
            border-radius: 12px;
            background: #2dd4bf;
            color: #032622;
            font-weight: 700;
            text-decoration: none;
        }
        .g-btn:hover { background: #5eead4; color: #032622; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>