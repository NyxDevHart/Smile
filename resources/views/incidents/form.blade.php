@extends('layouts.app')
@php $edition = $incident->exists; @endphp
@section('titre', $edition ? 'Modifier l\'incident' : 'Déclarer un incident')
@section('fil') <a href="{{ route('incidents.index') }}">Incidents</a> <span>/</span> <span>{{ $edition ? '#'.$incident->numero_incident : 'Déclarer' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier l\'incident n°'.$incident->numero_incident : 'Déclarer un incident de production' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        @if ($types->isEmpty())
            <div class="encart encart--alerte"><x-icone nom="info"/>Aucun type d'incident n'est défini. <a href="{{ route('types-incident.index') }}">Créez-en un d'abord.</a></div>
        @endif
        <form method="POST" action="{{ $edition ? route('incidents.update', $incident) : route('incidents.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-liste name="id_lot" label="Lot de production concerné" classe="plein" required
                :options="$lots->mapWithKeys(fn ($l) => [$l->id_lot => 'Lot #'.$l->id_lot.' - '.$l->produit->designation.' - '.$l->date_production->format('d/m/Y').' - ligne '.$l->numero_ligne])"
                :value="$incident->id_lot" aide="Un incident concerne un et un seul lot."/>
            <x-liste name="code_type" label="Type d'incident" required
                :options="$types->mapWithKeys(fn ($t) => [$t->code_type => $t->code_type.' - '.$t->libelle])" :value="$incident->code_type"/>
            <x-champ name="temps_arret_minutes" label="Temps d'arrêt (minutes)" type="number" min="0" :value="$incident->temps_arret_minutes" required data-minutes/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('incidents.show', $incident) : route('incidents.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Déclarer l\'incident' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
