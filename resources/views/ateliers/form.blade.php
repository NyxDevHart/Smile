@extends('layouts.app')
@php $edition = $atelier->exists; @endphp
@section('titre', $edition ? 'Modifier l\'atelier' : 'Créer un atelier')
@section('fil') <a href="{{ route('ateliers.index') }}">Ateliers</a> <span>/</span> <span>{{ $edition ? 'Modifier' : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>{{ $edition ? 'Modifier l\'atelier '.$atelier->numero_atelier : 'Créer un atelier' }}</h1></div>
</div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('ateliers.update', $atelier) : route('ateliers.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="numero_atelier" label="Numéro d'atelier" type="number" min="1" :value="$atelier->numero_atelier" :required="!$edition" :readonly="$edition" :aide="$edition ? 'Le numéro identifie l\'atelier et ne peut pas être modifié.' : null"/>
            <x-champ name="libelle" label="Libellé" :value="$atelier->libelle" required maxlength="150"/>
            <x-liste name="id_collaborateur" label="Responsable de l'atelier" classe="plein" required
                :options="$responsables->mapWithKeys(fn ($r) => [$r->id_collaborateur => $r->nom_complet])"
                :value="$atelier->id_collaborateur" aide="Un atelier a un seul responsable."/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('ateliers.show', $atelier) : route('ateliers.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Créer l\'atelier' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
