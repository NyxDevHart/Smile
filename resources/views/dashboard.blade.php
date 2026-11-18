@extends('layouts.app')
@section('titre', 'Tableau de bord')

@section('contenu')
@php $c = auth()->user(); @endphp
<div class="entete">
    <div class="entete__titre">
        <h1>Tableau de bord</h1>
        <p>{{ ucfirst(now()->translatedFormat('l d F Y')) }}</p>
    </div>
    <div class="entete__actions">
        @if ($c->aRole('COLLABORATEUR_RESPONSABLE'))
            <a href="{{ route('incidents.create') }}" class="btn btn--principal"><x-icone nom="incident"/>Déclarer un incident</a>
        @endif
        @if ($c->aRole('OPERATEUR'))
            <a href="{{ route('maintenances.create') }}" class="btn btn--principal"><x-icone nom="cle"/>Déclarer une maintenance</a>
        @endif
        @if ($c->aRole('RESPONSABLE_ATELIER'))
            <a href="{{ route('lots.create') }}" class="btn btn--clair"><x-icone nom="lot"/>Nouveau lot</a>
        @endif
    </div>
</div>

@if ($c->role === 'ADMINISTRATEUR' && $stats['en_attente'])
    <div class="encart encart--info"><x-icone nom="info"/>
        <span>{{ $stats['en_attente'] }} inscription(s) en attente de validation. <a href="{{ route('comptes.index') }}">Voir les comptes</a></span>
    </div>
@endif

<div class="kpis">
    <div class="kpi kpi--accent">
        <div class="kpi__libelle">Ateliers - lignes</div>
        <div class="kpi__valeur">{{ $stats['ateliers'] }}<small>/ {{ $stats['lignes'] }} lignes</small></div>
        <div class="kpi__note">{{ $stats['machines'] }} machines installées</div>
    </div>
    <div class="kpi">
        <div class="kpi__libelle">Opérateurs</div>
        <div class="kpi__valeur">{{ $stats['operateurs'] }}</div>
        <div class="kpi__note">{{ $stats['lots_mois'] }} lot(s) produit(s) ce mois</div>
    </div>
    <div class="kpi kpi--alerte">
        <div class="kpi__libelle">Temps d'arrêt cumulé</div>
        <div class="kpi__valeur">{{ intdiv($stats['arret_total'], 60) }}<small>h {{ str_pad($stats['arret_total'] % 60, 2, '0', STR_PAD_LEFT) }}</small></div>
        <div class="kpi__note">sur {{ $stats['incidents'] }} incident(s)</div>
    </div>
    <div class="kpi {{ $stats['stock_bas'] ? 'kpi--alerte' : 'kpi--ok' }}">
        <div class="kpi__libelle">Pièces en stock bas</div>
        <div class="kpi__valeur">{{ $stats['stock_bas'] }}</div>
        <div class="kpi__note">{{ $stats['maint_ouvertes'] }} maintenance(s) en cours</div>
    </div>
</div>

<div class="grille grille--2">
    <section class="carte">
        <div class="carte__entete">
            <h2>Derniers incidents</h2>
            @if ($c->aRole('COLLABORATEUR_RESPONSABLE'))<div class="actions"><a href="{{ route('incidents.index') }}" class="btn btn--clair btn--petit">Historique</a></div>@endif
        </div>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>N°</th><th>Type</th><th>Lot</th><th class="num">Arrêt</th></tr></thead>
                <tbody>
                @forelse ($incidents as $i)
                    <tr>
                        <td><span class="ref">#{{ $i->numero_incident }}</span></td>
                        <td>{{ $i->type->libelle }}<div class="discret">{{ $i->created_at->diffForHumans() }}</div></td>
                        <td>Lot #{{ $i->id_lot }} <span class="discret">- ligne {{ $i->lot->numero_ligne }}</span></td>
                        <td class="num"><span class="badge badge--alerte badge--simple">{{ $i->temps_arret_minutes }} min</span></td>
                    </tr>
                @empty
                    <x-vide icone="incident" colonnes="4">Aucun incident enregistré.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="carte">
        <div class="carte__entete"><h2>Temps d'arrêt par type d'incident</h2></div>
        <div class="carte__corps">
            @php $max = max(1, (int) $arretParType->max('total')); @endphp
            <div class="barres">
            @forelse ($arretParType as $t)
                <div class="barres__ligne">
                    <span>{{ $t->libelle }} <span class="discret">({{ $t->nombre }})</span></span>
                    <div class="barres__piste"><div class="barres__remplissage" style="width: {{ round($t->total / $max * 100) }}%"></div></div>
                    <span class="barres__valeur">{{ $t->total }} min</span>
                </div>
            @empty
                <p class="discret">Pas encore de données.</p>
            @endforelse
            </div>
        </div>
    </section>

    <section class="carte">
        <div class="carte__entete">
            <h2>Maintenances récentes</h2>
            @if ($c->aRole('OPERATEUR'))<div class="actions"><a href="{{ route('maintenances.index') }}" class="btn btn--clair btn--petit">Tout voir</a></div>@endif
        </div>
        <ul class="liste-simple">
            @forelse ($maintenances as $m)
                <li>
                    <x-icone nom="machine" width="18" height="18" style="color:var(--encre-3)"/>
                    <div>
                        <strong>{{ $m->machine->nom }}</strong>
                        <div class="discret">{{ $m->debut->format('d/m/Y H:i') }} - {{ $m->interventions->map(fn ($i) => $i->operateur->nom_complet)->implode(', ') }}</div>
                    </div>
                    <span class="droite">
                        @if (is_null($m->duree_minutes))
                            <span class="badge badge--info">En cours</span>
                        @else
                            <span class="badge badge--ok">{{ $m->duree_minutes }} min</span>
                        @endif
                    </span>
                </li>
            @empty
                <li class="discret">Aucune maintenance.</li>
            @endforelse
        </ul>
    </section>

    <section class="carte">
        <div class="carte__entete">
            <h2>Pièces à réapprovisionner</h2>
            @if ($c->aRole('OPERATEUR'))<div class="actions"><a href="{{ route('pieces.index', ['stock' => 'bas']) }}" class="btn btn--clair btn--petit">Voir le stock</a></div>@endif
        </div>
        <ul class="liste-simple">
            @forelse ($piecesBasses as $p)
                <li>
                    <span class="ref">{{ $p->reference_piece }}</span>
                    <span>{{ $p->libelle }}</span>
                    <span class="droite"><span class="badge {{ $p->quantite_stock == 0 ? 'badge--danger' : 'badge--alerte' }}">{{ $p->quantite_stock }} en stock</span></span>
                </li>
            @empty
                <li class="discret">Tous les stocks sont au-dessus du seuil.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
