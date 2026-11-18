<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') | Smile</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="page-invite">
    <main class="invite">
        <a href="{{ route('accueil') }}" class="invite__marque"><x-logo :taille="44"/><span>Smile</span></a>
        <div class="invite__carte">
            @yield('contenu')
        </div>
        <p class="invite__pied">Projet Agile TWIN3 - ESATIC 2026</p>
    </main>
    @include('partials.flash')
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
