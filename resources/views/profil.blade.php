@extends('layouts.app')
@section('titre', 'Mon profil')
@section('fil') <span>Mon profil</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Mon profil</h1></div>
</div>

<div class="grille grille--2">
    <section class="carte">
        <div class="carte__entete"><h2>Mes informations</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Identifiant</dt><dd>{{ $compte->identifiant }}</dd>
                <dt>Rôle</dt><dd>{{ $compte->libelleRole() }}</dd>
                @if ($compte->operateur)
                    <dt>Nom</dt><dd>{{ $compte->operateur->nom_complet }}</dd>
                    <dt>Matricule</dt><dd>{{ $compte->operateur->matricule }}</dd>
                    <dt>Équipe</dt><dd>{{ $compte->operateur->equipe->libelle }}</dd>
                    <dt>Dans l'usine depuis</dt><dd>{{ $compte->operateur->date_entree->format('d/m/Y') }}</dd>
                @elseif ($compte->collaborateur)
                    <dt>Nom</dt><dd>{{ $compte->collaborateur->nom_complet }}</dd>
                    <dt>Ateliers dirigés</dt><dd>{{ $compte->collaborateur->ateliers->pluck('libelle')->implode(', ') ?: 'Aucun' }}</dd>
                    <dt>Équipes encadrées</dt><dd>{{ $compte->collaborateur->equipes->pluck('libelle')->implode(', ') ?: 'Aucune' }}</dd>
                @endif
                <dt>Compte créé le</dt><dd>{{ $compte->created_at?->format('d/m/Y') ?? '-' }}</dd>
            </dl>
        </div>
    </section>

    <section class="carte">
        <div class="carte__entete"><h2>Changer mon mot de passe</h2></div>
        <div class="carte__corps">
            <form method="POST" action="{{ route('profil.mot-de-passe') }}">
                @csrf @method('PUT')
                <x-champ name="mot_de_passe_actuel" label="Mot de passe actuel" type="password" required autocomplete="current-password"/>
                <div style="height:14px"></div>
                <x-champ name="mot_de_passe" label="Nouveau mot de passe" type="password" required autocomplete="new-password" aide="8 caractères minimum, avec des lettres et des chiffres"/>
                <div style="height:14px"></div>
                <x-champ name="mot_de_passe_confirmation" label="Confirmer le nouveau mot de passe" type="password" required autocomplete="new-password"/>
                <div style="height:18px"></div>
                <button type="submit" class="btn btn--sombre">Modifier le mot de passe</button>
            </form>
        </div>
    </section>
</div>
@endsection
