@extends('layouts.app')
@section('titre', 'Lignes de production')
@section('fil') <span>Lignes de production</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Lignes de production</h1><p>Lignes de fabrication des ateliers, avec leurs machines et leurs lots.</p></div>
    <div class="entete__actions"><a href="{{ route('lignes.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Ajouter une ligne</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <select name="atelier" class="saisie-filtre">
            <option value="">Tous les ateliers</option>
            @foreach ($ateliers as $a)<option value="{{ $a->numero_atelier }}" @selected(request('atelier') == $a->numero_atelier)>AT-{{ $a->numero_atelier }} - {{ $a->libelle }}</option>@endforeach
        </select>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Ligne</th><th>Atelier</th><th class="num">Opérateurs nécessaires</th><th class="num">Machines</th><th class="num">Lots</th><th></th></tr></thead>
            <tbody>
            @forelse ($lignes as $l)
                <tr>
                    <td><a class="lien-ligne" href="{{ route('lignes.show', $l) }}"><span class="ref">L-{{ $l->numero_ligne }}</span></a></td>
                    <td>{{ $l->atelier->libelle }} <span class="discret">AT-{{ $l->numero_atelier }}</span></td>
                    <td class="num">{{ $l->nb_operateurs_necessaires }}</td>
                    <td class="num">{{ $l->machines_count }}</td>
                    <td class="num">{{ $l->lots_count }}</td>
                    <td class="actions">
                        <a href="{{ route('lignes.show', $l) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('lignes.edit', $l) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('lignes.destroy', $l)" :message="'Supprimer la ligne '.$l->numero_ligne.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="ligne" colonnes="6" :lien="route('lignes.create')" action="Ajouter une ligne">Aucune ligne de production.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $lignes->links() }}
</section>
@endsection
