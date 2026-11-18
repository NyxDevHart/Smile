@extends('layouts.app')
@php $edition = $fournisseur->exists; @endphp
@section('titre', $edition ? 'Modifier le fournisseur' : 'Ajouter un fournisseur')
@section('fil') <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a> <span>/</span> <span>{{ $edition ? $fournisseur->code_fournisseur : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier '.$fournisseur->raison_sociale : 'Ajouter un fournisseur' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('fournisseurs.update', $fournisseur) : route('fournisseurs.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="code_fournisseur" label="Code fournisseur" :value="$fournisseur->code_fournisseur" :required="!$edition" :readonly="$edition" maxlength="30" placeholder="F-XXXX"/>
            <x-champ name="raison_sociale" label="Raison sociale" :value="$fournisseur->raison_sociale" required maxlength="150"/>
            <x-champ name="adresse" label="Adresse" :value="$fournisseur->adresse" required maxlength="255" classe="plein"/>
            <x-champ name="telephone" label="Téléphone" type="tel" :value="$fournisseur->telephone" required maxlength="30" placeholder="+225 07 00 00 00 00"/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('fournisseurs.show', $fournisseur) : route('fournisseurs.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Ajouter le fournisseur' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
