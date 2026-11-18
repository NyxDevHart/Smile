@extends('layouts.app')
@php $edition = $piece->exists; @endphp
@section('titre', $edition ? 'Modifier la pièce' : 'Nouvelle pièce')
@section('fil') <a href="{{ route('pieces.index') }}">Pièces</a> <span>/</span> <span>{{ $edition ? $piece->reference_piece : 'Nouvelle' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier '.$piece->libelle : 'Nouvelle pièce' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('pieces.update', $piece) : route('pieces.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="reference_piece" label="Référence" :value="$piece->reference_piece" :required="!$edition" :readonly="$edition" maxlength="50" placeholder="PC-XXX-00"/>
            <x-champ name="libelle" label="Libellé" :value="$piece->libelle" required maxlength="150"/>
            <x-champ name="prix_unitaire_ht" label="Prix unitaire HT (FCFA)" type="number" min="0" step="0.01" :value="$piece->prix_unitaire_ht" required/>
            <x-champ name="quantite_stock" label="Quantité en stock" type="number" min="0" :value="$piece->quantite_stock" required/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('pieces.show', $piece) : route('pieces.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Enregistrer la pièce' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
