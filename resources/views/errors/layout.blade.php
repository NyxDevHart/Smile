<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') | Smile</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="page-invite">
    <main class="invite erreur-page">
        <svg width="84" height="84" viewBox="0 0 64 64" aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#FFC72C"/>
            <circle cx="22" cy="25" r="4.5" fill="#1d1f23"/>
            <circle cx="42" cy="25" r="4.5" fill="#1d1f23"/>
            {{-- bouche triste pour les erreurs --}}
            <path d="M19 47c3.5-6 8-9 13-9s9.5 3 13 9" fill="none" stroke="#1d1f23" stroke-width="5" stroke-linecap="round"/>
        </svg>
        <p class="erreur-page__code">Erreur @yield('code')</p>
        <h1>@yield('titre')</h1>
        <p class="erreur-page__texte">@yield('texte')</p>
        <div class="erreur-page__actions">
            <a href="javascript:history.back()" class="btn btn--clair">Page précédente</a>
            <a href="/tableau-de-bord" class="btn btn--principal">Retour à l'accueil</a>
        </div>
    </main>
</body>
</html>
