@extends('layouts.app')
@php $edition = $ligne->exists; @endphp
@section('titre', $edition ? 'Modifier la ligne' : 'Ajouter une ligne')
@section('fil') <a href="{{ route('lignes.index') }}">Lignes</a> <span>/</span> <span>{{ $edition ? 'Modifier' : 'Nouvelle' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier la ligne '.$ligne->numero_ligne : 'Ajouter une ligne de production' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('lignes.update', $ligne) : route('lignes.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="numero_ligne" label="Numéro de ligne" type="number" min="1" :value="$ligne->numero_ligne" :required="!$edition" :readonly="$edition"/>
            <x-champ name="nb_operateurs_necessaires" label="Nombre d'opérateurs nécessaires" type="number" min="1" :value="$ligne->nb_operateurs_necessaires" required/>
            <x-liste name="numero_atelier" label="Atelier" classe="plein" required
                :options="$ateliers->mapWithKeys(fn ($a) => [$a->numero_atelier => 'AT-'.$a->numero_atelier.' - '.$a->libelle])"
                :value="$ligne->numero_atelier" aide="La ligne sera rattachée à l'atelier sélectionné."/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('lignes.show', $ligne) : route('lignes.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Ajouter la ligne' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
