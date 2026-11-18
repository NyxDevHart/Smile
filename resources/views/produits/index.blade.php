@extends('layouts.app')
@section('titre', 'Produits')
@section('fil') <span>Produits</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Produits</h1><p>Produits fabriqués par l'usine.</p></div>
    <div class="entete__actions"><a href="{{ route('produits.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Enregistrer un produit</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET">
        <div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" name="q" value="{{ request('q') }}" placeholder="Référence ou désignation…"></div>
        <button class="btn btn--clair btn--petit">Filtrer</button>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Référence</th><th>Désignation</th><th class="num">Prix de vente</th><th class="num">Stock</th><th class="num">Lots</th><th></th></tr></thead>
            <tbody>
            @forelse ($produits as $p)
                <tr>
                    <td><span class="ref">{{ $p->reference_produit }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('produits.show', $p) }}">{{ $p->designation }}</a></td>
                    <td class="num">{{ number_format($p->prix_vente_unitaire, 0, ',', ' ') }} F</td>
                    <td class="num">{{ $p->quantite_stock }}</td>
                    <td class="num">{{ $p->lots_count }}</td>
                    <td class="actions">
                        <a href="{{ route('produits.show', $p) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('produits.edit', $p) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('produits.destroy', $p)" :message="'Supprimer le produit '.$p->designation.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="produit" colonnes="6" :lien="route('produits.create')" action="Enregistrer un produit">Aucun produit.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $produits->links() }}
</section>
@endsection
