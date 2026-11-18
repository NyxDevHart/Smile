@extends('layouts.invite')
@section('titre', 'Connexion')

@section('contenu')
    <h2>Connexion</h2>
    <p class="invite__intro">Connectez-vous pour accéder à votre espace.</p>

    @error('identifiant')
        <div class="encart encart--erreur"><x-icone nom="erreur"/>{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="champ">
            <label for="identifiant">Identifiant</label>
            <input id="identifiant" type="text" name="identifiant" value="{{ old('identifiant') }}" required autofocus autocomplete="username">
        </div>
        <div class="champ">
            <label for="password">Mot de passe</label>
            <div class="mdp">
                <input id="password" type="password" name="password" required autocomplete="current-password">
                <button type="button" class="mdp__voir" data-voir-mdp="password" aria-label="Afficher le mot de passe"><x-icone nom="oeil"/></button>
            </div>
        </div>
        <div class="champ">
            <label class="case"><input type="checkbox" name="souvenir" value="1"> Se souvenir de moi</label>
        </div>
        <button type="submit" class="btn btn--principal btn--bloc">Se connecter</button>
    </form>

    <p class="invite__lien">Pas encore de compte ? <a href="{{ route('inscription') }}">Créer un compte</a></p>
@endsection
