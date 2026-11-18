@extends('layouts.app')
@section('titre', 'Opérateurs')
@section('fil') <span>Opérateurs</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Opérateurs</h1><p>Les ouvriers de l'usine ; chacun appartient à une seule équipe.</p></div>
    <div class="entete__actions"><a href="{{ route('operateurs.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Ajouter un opérateur</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" name="q" value="{{ request('q') }}" placeholder="Nom, prénom ou matricule…"></div>
        <select name="equipe" class="saisie-filtre">
            <option value="">Toutes les équipes</option>
            @foreach ($equipes as $e)<option value="{{ $e->numero_equipe }}" @selected(request('equipe') == $e->numero_equipe)>{{ $e->libelle }}</option>@endforeach
        </select>
        <button class="btn btn--clair btn--petit">Filtrer</button>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Matricule</th><th>Nom</th><th>Équipe</th><th>Entrée</th><th></th></tr></thead>
            <tbody>
            @forelse ($operateurs as $o)
                <tr>
                    <td><span class="ref">{{ $o->matricule }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('operateurs.show', $o) }}">{{ $o->nom_complet }}</a></td>
                    <td>{{ $o->equipe->libelle }}</td>
                    <td>{{ $o->date_entree->format('d/m/Y') }} <span class="discret">- {{ $o->date_entree->diffForHumans(null, true) }}</span></td>
                    <td class="actions">
                        <a href="{{ route('operateurs.show', $o) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('operateurs.edit', $o) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('operateurs.destroy', $o)" :message="'Supprimer l\'opérateur '.$o->nom_complet.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="operateur" colonnes="5" :lien="route('operateurs.create')" action="Ajouter un opérateur">Aucun opérateur trouvé.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $operateurs->links() }}
</section>
@endsection
