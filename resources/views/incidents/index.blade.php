@extends('layouts.app')
@section('titre', 'Incidents')
@section('fil') <span>Incidents</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Historique des incidents</h1><p>Incidents de production, chacun lié à un lot et à un type.</p></div>
    <div class="entete__actions">
        <a href="{{ route('incidents.export', request()->query()) }}" class="btn btn--clair"><x-icone nom="telecharger"/>Exporter</a>
        <a href="{{ route('types-incident.index') }}" class="btn btn--clair"><x-icone nom="etiquette"/>Types d'incident</a>
        <a href="{{ route('incidents.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Déclarer un incident</a>
    </div>
</div>

<div class="kpis">
    <div class="kpi kpi--alerte"><div class="kpi__libelle">Incidents (filtre)</div><div class="kpi__valeur">{{ $incidents->total() }}</div></div>
    <div class="kpi"><div class="kpi__libelle">Temps d'arrêt</div><div class="kpi__valeur">{{ intdiv($totalArret, 60) }}<small>h {{ str_pad($totalArret % 60, 2, '0', STR_PAD_LEFT) }}</small></div></div>
    <div class="kpi"><div class="kpi__libelle">Arrêt moyen</div><div class="kpi__valeur">{{ $incidents->total() ? round($totalArret / $incidents->total()) : 0 }}<small>min</small></div></div>
</div>

<section class="carte">
    <form class="filtres" method="GET">
        <select name="type" class="saisie-filtre">
            <option value="">Tous les types</option>
            @foreach ($types as $t)<option value="{{ $t->code_type }}" @selected(request('type') === $t->code_type)>{{ $t->libelle }}</option>@endforeach
        </select>
        <input type="number" name="lot" class="saisie-filtre" value="{{ request('lot') }}" placeholder="N° de lot" min="1" style="min-width:120px;max-width:140px">
        <label class="discret">du <input type="date" name="du" class="saisie-filtre" value="{{ request('du') }}" style="min-width:0"></label>
        <label class="discret">au <input type="date" name="au" class="saisie-filtre" value="{{ request('au') }}" style="min-width:0"></label>
        <button class="btn btn--clair btn--petit">Filtrer</button>
        @if (request()->hasAny(['type', 'lot', 'du', 'au']))<a href="{{ route('incidents.index') }}" class="btn btn--clair btn--petit">Réinitialiser</a>@endif
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>N°</th><th>Date</th><th>Type</th><th>Lot concerné</th><th class="num">Temps d'arrêt</th><th></th></tr></thead>
            <tbody>
            @forelse ($incidents as $i)
                <tr>
                    <td><a class="lien-ligne" href="{{ route('incidents.show', $i) }}"><span class="ref">#{{ $i->numero_incident }}</span></a></td>
                    <td>{{ $i->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge badge--accent badge--simple">{{ $i->code_type }}</span> {{ $i->type->libelle }}</td>
                    <td><a href="{{ route('lots.show', $i->lot) }}">Lot #{{ $i->id_lot }}</a> <span class="discret">- {{ $i->lot->produit->designation }} - L-{{ $i->lot->numero_ligne }}</span></td>
                    <td class="num"><strong>{{ $i->temps_arret_minutes }}</strong> min</td>
                    <td class="actions">
                        <a href="{{ route('incidents.edit', $i) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('incidents.destroy', $i)" :message="'Supprimer l\'incident n°'.$i->numero_incident.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="incident" colonnes="6" :lien="route('incidents.create')" action="Déclarer un incident">Aucun incident pour ces critères.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $incidents->links() }}
</section>
@endsection
