@extends('layouts.app')
@php $edition = $produit->exists; @endphp
@section('titre', $edition ? 'Modifier le produit' : 'Enregistrer un produit')
@section('fil') <a href="{{ route('produits.index') }}">Produits</a> <span>/</span> <span>{{ $edition ? 'Modifier' : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier '.$produit->designation : 'Enregistrer un produit' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('produits.update', $produit) : route('produits.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="reference_produit" label="Référence" :value="$produit->reference_produit" :required="!$edition" :readonly="$edition" maxlength="50" placeholder="PRD-XXX-00"/>
            <x-champ name="designation" label="Désignation" :value="$produit->designation" required maxlength="150"/>
            <x-champ name="prix_vente_unitaire" label="Prix de vente unitaire (FCFA)" type="number" min="0" step="0.01" :value="$produit->prix_vente_unitaire" required/>
            <x-champ name="quantite_stock" label="Quantité en stock" type="number" min="0" :value="$produit->quantite_stock" required/>
            <div class="formulaire__actions">
                <a href="{{ $edition ? route('produits.show', $produit) : route('produits.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Enregistrer le produit' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
