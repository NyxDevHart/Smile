@extends('layouts.app')
@section('titre', 'Pièces & stock')
@section('fil') <span>Pièces</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Pièces & stock</h1><p>Pièces de rechange, quantités en stock, fournisseurs et nomenclature.</p></div>
 <div class="entete__actions"><a href="{{ route('pieces.export') }}" class="btn btn--clair"><x-icone nom="telecharger"/>Exporter le stock</a><a href="{{ route('pieces.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Nouvelle pièce</a></div>
</div>
<div class="kpis">
    <div class="kpi kpi--accent"><div class="kpi__libelle">Références</div><div class="kpi__valeur">{{ $pieces->total() }}</div></div>
    <div class="kpi"><div class="kpi__libelle">Valeur du stock HT</div><div class="kpi__valeur">{{ number_format($valeurStock, 0, ',', ' ') }}<small>F</small></div></div>
    <a class="kpi kpi--alerte" href="{{ route('pieces.index', ['stock' => 'bas']) }}"><div class="kpi__libelle">Stock bas (≤ {{ \App\Models\Piece::SEUIL_STOCK_BAS }})</div><div class="kpi__valeur">{{ \App\Models\Piece::where('quantite_stock', '<=', \App\Models\Piece::SEUIL_STOCK_BAS)->count() }}</div></a>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" name="q" value="{{ request('q') }}" placeholder="Référence ou libellé…"></div>
        <select name="stock" class="saisie-filtre">
            <option value="">Tout le stock</option>
            <option value="bas" @selected(request('stock') === 'bas')>Stock bas uniquement</option>
        </select>
        <button class="btn btn--clair btn--petit">Filtrer</button>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Référence</th><th>Libellé</th><th class="num">Prix HT</th><th>Stock</th><th class="num">Fournisseurs</th><th class="num">Composants</th><th></th></tr></thead>
            <tbody>
            @forelse ($pieces as $p)
                <tr>
                    <td><span class="ref">{{ $p->reference_piece }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('pieces.show', $p) }}">{{ $p->libelle }}</a></td>
                    <td class="num">{{ number_format($p->prix_unitaire_ht, 0, ',', ' ') }} F</td>
                    <td>
                        <span class="jauge {{ $p->stockBas() ? 'jauge--bas' : '' }}">
                            <span class="jauge__piste"><span class="jauge__remplissage" style="width: {{ min(100, $p->quantite_stock * 2.5) }}%"></span></span>
                            <strong>{{ $p->quantite_stock }}</strong>
                        </span>
                    </td>
                    <td class="num">{{ $p->fournisseurs_count }}</td>
                    <td class="num">{{ $p->composants_count ?: '-' }}</td>
                    <td class="actions">
                        <a href="{{ route('pieces.show', $p) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('pieces.edit', $p) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('pieces.destroy', $p)" :message="'Supprimer la pièce '.$p->libelle.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="piece" colonnes="7" :lien="route('pieces.create')" action="Nouvelle pièce">Aucune pièce.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pieces->links() }}
</section>
@endsection
