@extends('layouts.app')
@section('titre', 'Modifier le responsable')
@section('fil') <a href="{{ route('collaborateurs.index') }}">Responsables</a> <span>/</span> <span>{{ $collaborateur->nom_complet }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>Modifier {{ $collaborateur->nom_complet }}</h1></div></div>
<section class="carte" style="max-width:640px">
    <div class="carte__corps">
        <form method="POST" action="{{ route('collaborateurs.update', $collaborateur) }}" class="formulaire">
            @csrf @method('PUT')
            <x-champ name="nom" label="Nom" :value="$collaborateur->nom" required maxlength="100"/>
            <x-champ name="prenom" label="Prénom" :value="$collaborateur->prenom" required maxlength="100"/>
            <div class="formulaire__actions">
                <a href="{{ route('collaborateurs.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">Enregistrer</button>
            </div>
        </form>
    </div>
</section>
@endsection
