@extends('layouts.app')
@section('titre', 'Ateliers')
@section('fil') <span>Ateliers</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Ateliers</h1><p>Chaque atelier a un responsable et comporte plusieurs lignes de fabrication.</p></div>
    <div class="entete__actions"><a href="{{ route('ateliers.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Créer un atelier</a></div>
</div>

<section class="carte">
    <form class="filtres" method="GET">
        <div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un atelier (numéro, libellé)…"></div>
        <button class="btn btn--clair btn--petit">Filtrer</button>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>N°</th><th>Libellé</th><th>Responsable</th><th class="num">Lignes</th><th></th></tr></thead>
            <tbody>
            @forelse ($ateliers as $a)
                <tr>
                    <td><span class="ref">AT-{{ $a->numero_atelier }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('ateliers.show', $a) }}">{{ $a->libelle }}</a></td>
                    <td>{{ $a->responsable->nom_complet }}</td>
                    <td class="num">
                        {{ $a->lignes_count }}
                        @if ($a->lignes_count < 2)<span class="badge badge--alerte badge--simple" title="Le modèle prévoit au moins 2 lignes par atelier">&lt; 2</span>@endif
                    </td>
                    <td class="actions">
                        <a href="{{ route('ateliers.show', $a) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('ateliers.edit', $a) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('ateliers.destroy', $a)" :message="'Supprimer l\'atelier '.$a->libelle.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="usine" colonnes="5" :lien="route('ateliers.create')" action="Créer le premier atelier">Aucun atelier enregistré.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $ateliers->links() }}
</section>
@endsection
