@extends('layouts.app')
@php $edition = $machine->exists; @endphp
@section('titre', $edition ? 'Modifier la machine' : 'Affecter une machine')
@section('fil') <a href="{{ route('machines.index') }}">Machines</a> <span>/</span> <span>{{ $edition ? $machine->nom : 'Nouvelle' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier / réaffecter '.$machine->nom : 'Affecter une machine à une ligne' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('machines.update', $machine) : route('machines.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="libelle" label="Désignation de la machine" :value="$machine->libelle" maxlength="150" placeholder="Presse hydraulique" aide="Facultatif : l'identifiant de la machine est attribué automatiquement."/>
            <x-liste name="numero_ligne" label="Ligne de production" required
                :options="$lignes->mapWithKeys(fn ($l) => [$l->numero_ligne => 'Ligne '.$l->numero_ligne.' - '.$l->atelier->libelle])" :value="$machine->numero_ligne"/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('machines.show', $machine) : route('machines.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Affecter la machine' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
