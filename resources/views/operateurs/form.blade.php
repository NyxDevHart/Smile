@extends('layouts.app')
@php $edition = $operateur->exists; @endphp
@section('titre', $edition ? 'Modifier l\'opérateur' : 'Ajouter un opérateur')
@section('fil') <a href="{{ route('operateurs.index') }}">Opérateurs</a> <span>/</span> <span>{{ $edition ? $operateur->matricule : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier '.$operateur->nom_complet : 'Ajouter un opérateur' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('operateurs.update', $operateur) : route('operateurs.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="matricule" label="Matricule" :value="$operateur->matricule" :required="!$edition" :readonly="$edition" maxlength="30" placeholder="OP007"/>
            <x-champ name="date_entree" label="Date d'entrée dans la société" type="date" :value="$operateur->date_entree" required :max="now()->format('Y-m-d')"/>
            <x-champ name="nom" label="Nom" :value="$operateur->nom" required maxlength="100"/>
            <x-champ name="prenom" label="Prénom" :value="$operateur->prenom" required maxlength="100"/>
            <x-liste name="numero_equipe" label="Équipe" classe="plein" required
                :options="$equipes->mapWithKeys(fn ($e) => [$e->numero_equipe => 'Équipe '.$e->numero_equipe.' - '.$e->libelle])"
                :value="$operateur->numero_equipe" aide="Un opérateur appartient à une seule équipe."/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('operateurs.show', $operateur) : route('operateurs.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Ajouter l\'opérateur' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
