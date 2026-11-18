@extends('layouts.app')
@section('titre', 'Historique des achats')
@section('fil') <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a> <span>/</span> <span>Historique</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Historique des achats</h1><p>Tous les prix et dates d'achat mémorisés, par pièce et par fournisseur.</p></div>
    <div class="entete__actions"><a href="{{ route('fournisseurs.historique.export', request()->query()) }}" class="btn btn--clair"><x-icone nom="telecharger"/>Exporter</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <select name="piece" class="saisie-filtre">
            <option value="">Toutes les pièces</option>
            @foreach ($pieces as $p)<option value="{{ $p->reference_piece }}" @selected(request('piece') === $p->reference_piece)>{{ $p->libelle }}</option>@endforeach
        </select>
        <select name="fournisseur" class="saisie-filtre">
            <option value="">Tous les fournisseurs</option>
            @foreach ($fournisseurs as $f)<option value="{{ $f->code_fournisseur }}" @selected(request('fournisseur') === $f->code_fournisseur)>{{ $f->raison_sociale }}</option>@endforeach
        </select>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Date</th><th>Pièce</th><th>Fournisseur</th><th class="num">Prix unitaire</th><th class="num">Écart / prix catalogue</th></tr></thead>
            <tbody>
            @forelse ($achats as $a)
                @php $ecart = $a->piece->prix_unitaire_ht > 0 ? ($a->prix_achat_unitaire - $a->piece->prix_unitaire_ht) / $a->piece->prix_unitaire_ht * 100 : 0; @endphp
                <tr>
                    <td>{{ $a->date_achat->format('d/m/Y') }}</td>
                    <td><span class="ref">{{ $a->reference_piece }}</span> {{ $a->piece->libelle }}</td>
                    <td><a href="{{ route('fournisseurs.show', $a->fournisseur) }}">{{ $a->fournisseur->raison_sociale }}</a></td>
                    <td class="num">{{ number_format($a->prix_achat_unitaire, 0, ',', ' ') }} F</td>
                    <td class="num"><span class="badge badge--simple {{ $ecart > 0 ? 'badge--alerte' : 'badge--ok' }}">{{ $ecart > 0 ? '+' : '' }}{{ number_format($ecart, 1, ',', ' ') }} %</span></td>
                </tr>
            @empty
                <x-vide icone="historique" colonnes="5">Aucun achat pour ces critères.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $achats->links() }}
</section>
@endsection
