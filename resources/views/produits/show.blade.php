@extends('layouts.app')
@section('titre', $produit->designation)
@section('fil') <a href="{{ route('produits.index') }}">Produits</a> <span>/</span> <span>{{ $produit->reference_produit }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $produit->reference_produit }}</span><h1>{{ $produit->designation }}</h1></div>
    <div class="entete__actions">
        <a href="{{ route('produits.edit', $produit) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('produits.destroy', $produit)" :petit="false" libelle="Supprimer" :message="'Supprimer le produit '.$produit->designation.' ?'"/>
    </div>
</div>
<div class="grille grille--detail">
    <section class="carte">
        <div class="carte__entete"><h2>Lots fabriqués</h2><span class="compteur">{{ $produit->lots->count() }}</span></div>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Lot</th><th>Date</th><th>Ligne</th><th class="num">Incidents</th></tr></thead>
                <tbody>
                @forelse ($produit->lots as $lot)
                    <tr>
                        <td><a class="lien-ligne" href="{{ route('lots.show', $lot) }}">#{{ $lot->id_lot }}</a></td>
                        <td>{{ $lot->date_production->format('d/m/Y') }}</td>
                        <td><span class="ref">L-{{ $lot->numero_ligne }}</span></td>
                        <td class="num">@if($lot->incidents_count)<span class="badge badge--alerte badge--simple">{{ $lot->incidents_count }}</span>@else 0 @endif</td>
                    </tr>
                @empty
                    <x-vide icone="lot" colonnes="4">Ce produit n'a pas encore été fabriqué.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="carte">
        <div class="carte__entete"><h2>Informations</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Référence</dt><dd class="mono">{{ $produit->reference_produit }}</dd>
                <dt>Désignation</dt><dd>{{ $produit->designation }}</dd>
                <dt>Prix de vente</dt><dd>{{ number_format($produit->prix_vente_unitaire, 0, ',', ' ') }} FCFA</dd>
                <dt>Stock</dt><dd>{{ $produit->quantite_stock }} unité(s)</dd>
                <dt>Valeur du stock</dt><dd>{{ number_format($produit->prix_vente_unitaire * $produit->quantite_stock, 0, ',', ' ') }} FCFA</dd>
            </dl>
        </div>
    </section>
</div>
@endsection
