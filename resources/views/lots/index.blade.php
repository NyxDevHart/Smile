@extends('layouts.app')
@section('titre', 'Lots de production')
@section('fil') <span>Lots de production</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Lots de production</h1><p>Chaque lot est fabriqué sur une ligne, pour un produit, par un ou plusieurs opérateurs.</p></div>
    <div class="entete__actions"><a href="{{ route('lots.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Enregistrer un lot</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <select name="ligne" class="saisie-filtre">
            <option value="">Toutes les lignes</option>
            @foreach ($lignes as $l)<option value="{{ $l->numero_ligne }}" @selected(request('ligne') == $l->numero_ligne)>Ligne {{ $l->numero_ligne }}</option>@endforeach
        </select>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Lot</th><th>Date</th><th>Produit</th><th>Ligne</th><th class="num">Opérateurs</th><th class="num">Incidents</th><th></th></tr></thead>
            <tbody>
            @forelse ($lots as $lot)
                <tr>
                    <td><a class="lien-ligne" href="{{ route('lots.show', $lot) }}"><span class="ref">#{{ $lot->id_lot }}</span></a></td>
                    <td>{{ $lot->date_production->format('d/m/Y') }}</td>
                    <td>{{ $lot->produit->designation }} <div class="discret mono">{{ $lot->reference_produit }}</div></td>
                    <td><span class="ref">L-{{ $lot->numero_ligne }}</span></td>
                    <td class="num">{{ $lot->operateurs_count }}</td>
                    <td class="num">@if($lot->incidents_count)<span class="badge badge--alerte badge--simple">{{ $lot->incidents_count }}</span>@else <span class="discret">0</span> @endif</td>
                    <td class="actions">
                        <a href="{{ route('lots.show', $lot) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('lots.edit', $lot) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('lots.destroy', $lot)" :message="'Supprimer le lot #'.$lot->id_lot.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="lot" colonnes="7" :lien="route('lots.create')" action="Enregistrer un lot">Aucun lot de production.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $lots->links() }}
</section>
@endsection
