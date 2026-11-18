@extends('layouts.app')
@section('titre', 'Maintenances')
@section('fil') <span>Maintenances</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Maintenances</h1><p>Interventions des opérateurs sur les machines, avec durée et pièces consommées.</p></div>
    <div class="entete__actions"><a href="{{ route('maintenances.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Déclarer une maintenance</a></div>
</div>
<section class="carte">
    <form class="filtres" method="GET" data-auto>
        <select name="statut" class="saisie-filtre">
            <option value="">Toutes</option>
            <option value="ouverte" @selected(request('statut') === 'ouverte')>En cours (durée non notée)</option>
            <option value="terminee" @selected(request('statut') === 'terminee')>Terminées</option>
        </select>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>N°</th><th>Machine</th><th>Début</th><th class="num">Durée</th><th>Opérateurs</th><th></th></tr></thead>
            <tbody>
            @forelse ($maintenances as $m)
                <tr>
                    <td><a class="lien-ligne" href="{{ route('maintenances.show', $m) }}"><span class="ref">MT-{{ $m->id_maintenance }}</span></a></td>
                    <td>{{ $m->machine->nom }} <div class="discret">Ligne {{ $m->machine->numero_ligne }}</div></td>
                    <td>{{ $m->debut->format('d/m/Y H:i') }}</td>
                    <td class="num">@if(is_null($m->duree_minutes))<span class="badge badge--info">En cours</span>@else{{ $m->duree_minutes }} min @endif</td>
                    <td>{{ $m->interventions->map(fn ($i) => $i->operateur->nom_complet)->implode(', ') }}</td>
                    <td class="actions">
                        <a href="{{ route('maintenances.show', $m) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('maintenances.edit', $m) }}" class="btn btn--clair btn--petit" title="Noter le temps"><x-icone nom="horloge"/></a>
                        <x-supprimer :action="route('maintenances.destroy', $m)" :message="'Supprimer la maintenance MT-'.$m->id_maintenance.' ? Les pièces consommées seront remises en stock.'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="cle" colonnes="6" :lien="route('maintenances.create')" action="Déclarer une maintenance">Aucune maintenance.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $maintenances->links() }}
</section>
@endsection
