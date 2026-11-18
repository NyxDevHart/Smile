<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smile</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="page-splash">
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="splash" id="splash">
        <svg class="splash__logo" viewBox="0 0 64 64" aria-hidden="true">
            <circle class="splash__visage" cx="32" cy="32" r="30"/>
            <circle class="splash__oeil" cx="22" cy="25" r="4.5"/>
            <circle class="splash__oeil splash__oeil--d" cx="42" cy="25" r="4.5"/>
            <path class="splash__sourire" d="M17 37c3.5 8 9 12 15 12s11.5-4 15-12"/>
        </svg>
        <h1 class="splash__nom">Smile</h1>
        <p class="splash__sous-titre">Gestion d'usine</p>
        <div class="splash__barre"><span></span></div>
        <span class="splash__aide">Cliquez pour continuer</span>
    </a>
    <script>
        // on reste ~3 s sur l'ecran Smile puis on passe a la suite
        setTimeout(function () {
            document.getElementById('splash').classList.add('splash--sortie');
            setTimeout(function () { window.location.href = document.getElementById('splash').href; }, 400);
        }, 3000);
    </script>
</body>
</html>
