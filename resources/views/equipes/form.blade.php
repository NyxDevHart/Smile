@extends('layouts.app')
@php $edition = $equipe->exists; @endphp
@section('titre', $edition ? 'Modifier l\'équipe' : 'Ajouter une équipe')
@section('fil') <a href="{{ route('equipes.index') }}">Équipes</a> <span>/</span> <span>{{ $edition ? $equipe->libelle : 'Nouvelle' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier l\'équipe '.$equipe->numero_equipe : 'Ajouter une équipe' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('equipes.update', $equipe) : route('equipes.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="numero_equipe" label="Numéro d'équipe" type="number" min="1" :value="$equipe->numero_equipe" :required="!$edition" :readonly="$edition"/>
            <x-champ name="libelle" label="Libellé" :value="$equipe->libelle" required maxlength="150"/>
            <x-liste name="id_collaborateur" label="Collaborateur responsable" classe="plein" required
                :options="$responsables->mapWithKeys(fn ($r) => [$r->id_collaborateur => $r->nom_complet])" :value="$equipe->id_collaborateur"/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('equipes.show', $equipe) : route('equipes.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Ajouter l\'équipe' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
