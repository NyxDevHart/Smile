@extends('layouts.app')
@section('titre', 'Équipes')
@section('fil') <span>Équipes</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Équipes</h1><p>Chaque équipe a un seul collaborateur responsable.</p></div>
    <div class="entete__actions"><a href="{{ route('equipes.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Ajouter une équipe</a></div>
</div>
<section class="carte">
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>N°</th><th>Libellé</th><th>Responsable</th><th class="num">Membres</th><th></th></tr></thead>
            <tbody>
            @forelse ($equipes as $e)
                <tr>
                    <td><span class="ref">EQ-{{ $e->numero_equipe }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('equipes.show', $e) }}">{{ $e->libelle }}</a></td>
                    <td>{{ $e->responsable->nom_complet }}</td>
                    <td class="num">{{ $e->operateurs_count }}</td>
                    <td class="actions">
                        <a href="{{ route('equipes.show', $e) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('equipes.edit', $e) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('equipes.destroy', $e)" :message="'Supprimer l\'équipe '.$e->libelle.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="equipe" colonnes="5" :lien="route('equipes.create')" action="Ajouter une équipe">Aucune équipe.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $equipes->links() }}
</section>
@endsection
