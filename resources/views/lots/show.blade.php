@extends('layouts.app')
@section('titre', 'Lot #'.$lot->id_lot)
@section('fil') <a href="{{ route('lots.index') }}">Lots</a> <span>/</span> <span>#{{ $lot->id_lot }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $lot->date_production->translatedFormat('d F Y') }}</span><h1>Lot de production #{{ $lot->id_lot }}</h1></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        @if (auth()->user()->aRole('COLLABORATEUR_RESPONSABLE'))
            <a href="{{ route('incidents.create', ['lot' => $lot->id_lot]) }}" class="btn btn--principal"><x-icone nom="incident"/>Déclarer un incident</a>
        @endif
        <a href="{{ route('lots.edit', $lot) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('lots.destroy', $lot)" :petit="false" libelle="Supprimer" :message="'Supprimer le lot #'.$lot->id_lot.' ?'"/>
    </div>
</div>
<div class="grille grille--detail">
    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Opérateurs</h2><span class="compteur">{{ $lot->operateurs->count() }} / {{ $lot->ligne->nb_operateurs_necessaires }} nécessaires</span></div>
            <ul class="liste-simple">
                @foreach ($lot->operateurs as $o)
                    <li><span class="ref">{{ $o->matricule }}</span>{{ $o->nom_complet }}<span class="droite discret">{{ $o->equipe->libelle }}</span></li>
                @endforeach
            </ul>
        </section>
        <section class="carte">
            <div class="carte__entete"><h2>Incidents liés</h2><span class="compteur">{{ $lot->incidents->count() }}</span></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>N°</th><th>Type</th><th>Déclaré le</th><th class="num">Temps d'arrêt</th></tr></thead>
                    <tbody>
                    @forelse ($lot->incidents as $i)
                        <tr>
                            <td>@if(auth()->user()->aRole('COLLABORATEUR_RESPONSABLE'))<a class="lien-ligne" href="{{ route('incidents.show', $i) }}">#{{ $i->numero_incident }}</a>@else #{{ $i->numero_incident }} @endif</td>
                            <td>{{ $i->type->libelle }}</td>
                            <td>{{ $i->created_at->format('d/m/Y H:i') }}</td>
                            <td class="num">{{ $i->temps_arret_minutes }} min</td>
                        </tr>
                    @empty
                        <x-vide icone="ok" colonnes="4">Aucun incident sur ce lot.</x-vide>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <section class="carte">
        <div class="carte__entete"><h2>Informations</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Date</dt><dd>{{ $lot->date_production->format('d/m/Y') }}</dd>
                <dt>Produit</dt><dd>{{ $lot->produit->designation }}<div class="discret mono">{{ $lot->reference_produit }}</div></dd>
                <dt>Ligne</dt><dd>L-{{ $lot->numero_ligne }}</dd>
                <dt>Atelier</dt><dd>{{ $lot->ligne->atelier->libelle }}</dd>
                <dt>Arrêt cumulé</dt><dd>{{ $lot->incidents->sum('temps_arret_minutes') }} min</dd>
            </dl>
        </div>
    </section>
</div>
@endsection
