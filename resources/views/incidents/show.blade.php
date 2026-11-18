@extends('layouts.app')
@section('titre', 'Incident #'.$incident->numero_incident)
@section('fil') <a href="{{ route('incidents.index') }}">Incidents</a> <span>/</span> <span>#{{ $incident->numero_incident }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $incident->code_type }}</span><h1>Incident n°{{ $incident->numero_incident }}</h1><p>{{ $incident->type->libelle }} - déclaré le {{ $incident->created_at->format('d/m/Y à H:i') }}</p></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('incidents.edit', $incident) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('incidents.destroy', $incident)" :petit="false" libelle="Supprimer" :message="'Supprimer l\'incident n°'.$incident->numero_incident.' ?'"/>
    </div>
</div>
<div class="grille grille--2">
    <section class="carte">
        <div class="carte__entete"><h2>Incident</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Numéro</dt><dd>{{ $incident->numero_incident }}</dd>
                <dt>Type</dt><dd>{{ $incident->type->libelle }} <span class="ref">{{ $incident->code_type }}</span></dd>
                <dt>Temps d'arrêt</dt><dd><span class="badge badge--alerte badge--simple">{{ $incident->temps_arret_minutes }} min</span></dd>
                <dt>Déclaré le</dt><dd>{{ $incident->created_at->format('d/m/Y H:i') }}</dd>
                <dt>Modifié le</dt><dd>{{ $incident->updated_at->format('d/m/Y H:i') }}</dd>
            </dl>
        </div>
    </section>
    <section class="carte">
        <div class="carte__entete"><h2>Lot concerné</h2><div class="actions"><a href="{{ route('lots.show', $incident->lot) }}" class="btn btn--clair btn--petit">Voir le lot</a></div></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Lot</dt><dd>#{{ $incident->id_lot }}</dd>
                <dt>Date</dt><dd>{{ $incident->lot->date_production->format('d/m/Y') }}</dd>
                <dt>Produit</dt><dd>{{ $incident->lot->produit->designation }}</dd>
                <dt>Ligne / atelier</dt><dd>L-{{ $incident->lot->numero_ligne }} - {{ $incident->lot->ligne->atelier->libelle }}</dd>
                <dt>Opérateurs</dt><dd>{{ $incident->lot->operateurs->pluck('nom_complet')->implode(', ') }}</dd>
            </dl>
        </div>
    </section>
</div>
@endsection
