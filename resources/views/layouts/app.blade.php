<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'Tableau de bord') | Smile</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php
    $compte = auth()->user();
    // menu : [route, libelle, icone, roles autorises, routes actives]
    $menu = [
        'Production' => [
            ['ateliers.index', 'Ateliers', 'usine', ['RESPONSABLE_ATELIER'], 'ateliers.*'],
            ['lignes.index', 'Lignes de production', 'ligne', ['RESPONSABLE_ATELIER'], 'lignes.*'],
            ['produits.index', 'Produits', 'produit', ['RESPONSABLE_ATELIER'], 'produits.*'],
            ['lots.index', 'Lots de production', 'lot', ['RESPONSABLE_ATELIER', 'COLLABORATEUR_RESPONSABLE'], 'lots.*'],
        ],
        'Personnel' => [
            ['operateurs.index', 'Opérateurs', 'operateur', ['RESPONSABLE_ATELIER', 'COLLABORATEUR_RESPONSABLE'], 'operateurs.*'],
            ['equipes.index', 'Équipes', 'equipe', ['COLLABORATEUR_RESPONSABLE'], 'equipes.*'],
        ],
        'Incidents' => [
            ['incidents.index', 'Incidents', 'incident', ['COLLABORATEUR_RESPONSABLE'], 'incidents.*'],
            ['types-incident.index', "Types d'incident", 'etiquette', ['COLLABORATEUR_RESPONSABLE'], 'types-incident.*'],
        ],
        'Maintenance' => [
            ['machines.index', 'Machines', 'machine', ['OPERATEUR'], 'machines.*'],
            ['maintenances.index', 'Maintenances', 'cle', ['OPERATEUR'], 'maintenances.*'],
            ['pieces.index', 'Pièces & stock', 'piece', ['OPERATEUR'], 'pieces.*'],
        ],
        'Administration' => [
            ['fournisseurs.index', 'Fournisseurs', 'fournisseur', ['ADMINISTRATEUR'], 'fournisseurs.index|fournisseurs.show|fournisseurs.create|fournisseurs.edit'],
            ['fournisseurs.historique', 'Historique des achats', 'historique', ['ADMINISTRATEUR'], 'fournisseurs.historique'],
            ['collaborateurs.index', 'Responsables', 'responsable', ['ADMINISTRATEUR'], 'collaborateurs.*'],
            ['comptes.index', 'Comptes utilisateurs', 'compte', ['ADMINISTRATEUR'], 'comptes.*'],
        ],
    ];
    $initiales = collect(explode(' ', $compte->nomAffiche()))->map(fn ($m) => mb_substr($m, 0, 1))->take(2)->implode('');
@endphp
<div class="app">
    <aside class="menu" aria-label="Navigation principale">
        <a href="{{ route('dashboard') }}" class="menu__marque">
            <x-logo :taille="34"/>
            <span class="menu__nom">Smile</span>
        </a>
        <div class="menu__groupe">
            <a href="{{ route('dashboard') }}" class="menu__lien {{ request()->routeIs('dashboard') ? 'actif' : '' }}"><x-icone nom="tableau"/>Tableau de bord</a>
        </div>
        @foreach ($menu as $groupe => $liens)
            @php $visibles = array_filter($liens, fn ($l) => $compte->aRole(...$l[3])); @endphp
            @if (count($visibles))
                <div class="menu__groupe">
                    <div class="menu__titre">{{ $groupe }}</div>
                    @foreach ($visibles as [$route, $libelle, $icone, $roles, $motif])
                        <a href="{{ route($route) }}" class="menu__lien {{ request()->routeIs(...explode('|', $motif)) ? 'actif' : '' }}"><x-icone :nom="$icone"/>{{ $libelle }}</a>
                    @endforeach
                </div>
            @endif
        @endforeach
        <div class="menu__pied">Smile v1.0 - ESATIC TWIN3</div>
    </aside>
    <div class="voile"></div>

    <div class="principal">
        <header class="barre">
            <button type="button" class="barre__burger" data-burger aria-label="Ouvrir le menu"><x-icone nom="menu"/></button>
            <div class="barre__fil">
                <a href="{{ route('dashboard') }}">Accueil</a>
                @hasSection('fil') <span>/</span> @yield('fil') @endif
            </div>
            <div class="barre__droite">
                <a href="{{ route('profil') }}" class="utilisateur" title="Mon profil">
                    <span class="utilisateur__avatar">{{ mb_strtoupper($initiales) }}</span>
                    <span class="utilisateur__texte">
                        <span class="utilisateur__nom">{{ $compte->nomAffiche() }}</span>
                        <span class="utilisateur__role">{{ $compte->libelleRole() }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--clair btn--petit" title="Se déconnecter"><x-icone nom="sortie"/><span class="utilisateur__texte">Déconnexion</span></button>
                </form>
            </div>
        </header>

        <main class="contenu">
            @yield('contenu')
        </main>
    </div>
</div>

@include('partials.flash')

<div class="modale" id="modale-confirmation" role="dialog" aria-modal="true" aria-labelledby="modale-titre">
    <div class="modale__boite">
        <div class="modale__icone"><x-icone nom="corbeille"/></div>
        <h3 id="modale-titre" data-titre>Confirmer la suppression</h3>
        <p data-message></p>
        <div class="modale__actions">
            <button type="button" class="btn btn--clair" data-annuler>Annuler</button>
            <button type="button" class="btn btn--danger-plein" data-valider>Supprimer</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
