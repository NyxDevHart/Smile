@extends('layouts.invite')
@section('titre', 'Inscription')

@section('contenu')
    <h2>Créer un compte</h2>
    <p class="invite__intro">Votre compte sera activé par l'administrateur.</p>

    <form method="POST" action="{{ route('inscription') }}" class="formulaire">
        @csrf
        <x-champ name="nom" label="Nom" required maxlength="100" autofocus/>
        <x-champ name="prenom" label="Prénom" required maxlength="100"/>
        <x-liste name="role" label="Je suis" classe="plein" required data-role-inscription
            :options="[
                'OPERATEUR' => 'Opérateur',
                'COLLABORATEUR_RESPONSABLE' => 'Collaborateur responsable (chef d\'équipe)',
                'RESPONSABLE_ATELIER' => 'Responsable des ateliers',
            ]"/>
        <div class="plein" data-bloc-matricule>
            <x-champ name="matricule" label="Matricule" maxlength="30" placeholder="ex : OP007" aide="Le matricule donné par l'usine. Le nom doit correspondre."/>
        </div>
        <x-champ name="identifiant" label="Identifiant de connexion" classe="plein" required maxlength="60" autocomplete="username" placeholder="ex : f.eboua"/>
        <x-champ name="mot_de_passe" label="Mot de passe" type="password" required autocomplete="new-password" aide="8 caractères minimum, avec des lettres et des chiffres"/>
        <x-champ name="mot_de_passe_confirmation" label="Confirmer" type="password" required autocomplete="new-password"/>
        <div class="plein">
            <button type="submit" class="btn btn--principal btn--bloc">Envoyer ma demande</button>
        </div>
    </form>

    <p class="invite__lien">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
@endsection
