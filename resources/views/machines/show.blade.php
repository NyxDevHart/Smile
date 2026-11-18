@extends('layouts.app')
@section('titre', $machine->nom)
@section('fil') <a href="{{ route('machines.index') }}">Machines</a> <span>/</span> <span>M{{ str_pad($machine->id_machine, 3, '0', STR_PAD_LEFT) }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">Ligne {{ $machine->numero_ligne }} - {{ $machine->ligne->atelier->libelle }}</span><h1>{{ $machine->nom }}</h1></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('maintenances.create', ['machine' => $machine->id_machine]) }}" class="btn btn--principal"><x-icone nom="cle"/>Déclarer une maintenance</a>
        <a href="{{ route('machines.edit', $machine) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('machines.destroy', $machine)" :petit="false" libelle="Supprimer" :message="'Supprimer la machine '.$machine->nom.' ?'"/>
    </div>
</div>
<section class="carte">
    <div class="carte__entete"><h2>Historique des maintenances</h2><span class="compteur">{{ $machine->maintenances->count() }} - {{ $machine->maintenances->sum('duree_minutes') }} min au total</span></div>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>N°</th><th>Début</th><th class="num">Durée</th><th>Opérateurs</th><th></th></tr></thead>
            <tbody>
            @forelse ($machine->maintenances as $m)
                <tr>
                    <td><span class="ref">MT-{{ $m->id_maintenance }}</span></td>
                    <td>{{ $m->debut->format('d/m/Y H:i') }}</td>
                    <td class="num">@if(is_null($m->duree_minutes))<span class="badge badge--info">En cours</span>@else{{ $m->duree_minutes }} min @endif</td>
                    <td>{{ $m->interventions->map(fn ($i) => $i->operateur->nom_complet)->implode(', ') }}</td>
                    <td class="actions"><a href="{{ route('maintenances.show', $m) }}" class="btn btn--clair btn--petit"><x-icone nom="oeil"/></a></td>
                </tr>
            @empty
                <x-vide icone="cle" colonnes="5">Aucune maintenance pour cette machine.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
