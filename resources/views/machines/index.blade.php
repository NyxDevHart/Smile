@extends('layouts.app')
@section('titre', 'Machines')
@section('fil') <span>Machines</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Machines</h1><p>Une ligne est constituée de machines ; une machine n'appartient qu'à une seule ligne.</p></div>
    <div class="entete__actions">
        <a href="{{ route('maintenances.create') }}" class="btn btn--clair"><x-icone nom="cle"/>Déclarer une maintenance</a>
        <a href="{{ route('machines.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Affecter une machine</a>
    </div>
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
            <thead><tr><th>Machine</th><th>Ligne</th><th>Atelier</th><th class="num">Maintenances</th><th>Dernière</th><th></th></tr></thead>
            <tbody>
            @forelse ($machines as $m)
                <tr>
                    <td><a class="lien-ligne" href="{{ route('machines.show', $m) }}">{{ $m->nom }}</a></td>
                    <td><span class="ref">L-{{ $m->numero_ligne }}</span></td>
                    <td>{{ $m->ligne->atelier->libelle }}</td>
                    <td class="num">{{ $m->maintenances_count }}</td>
                    <td>{{ $m->maintenances_max_debut ? \Illuminate\Support\Carbon::parse($m->maintenances_max_debut)->format('d/m/Y') : '-' }}</td>
                    <td class="actions">
                        <a href="{{ route('maintenances.create', ['machine' => $m->id_machine]) }}" class="btn btn--clair btn--petit" title="Déclarer une maintenance"><x-icone nom="cle"/></a>
                        <a href="{{ route('machines.edit', $m) }}" class="btn btn--clair btn--petit" title="Modifier / réaffecter"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('machines.destroy', $m)" :message="'Supprimer la machine '.$m->nom.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="machine" colonnes="6" :lien="route('machines.create')" action="Affecter une machine">Aucune machine.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $machines->links() }}
</section>
@endsection
