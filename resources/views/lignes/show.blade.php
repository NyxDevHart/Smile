@extends('layouts.app')
@section('titre', 'Ligne '.$ligne->numero_ligne)
@section('fil') <a href="{{ route('lignes.index') }}">Lignes</a> <span>/</span> <span>L-{{ $ligne->numero_ligne }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $ligne->atelier->libelle }}</span><h1>Ligne L-{{ $ligne->numero_ligne }}</h1></div>
    <div class="entete__actions">
        <a href="{{ route('lignes.edit', $ligne) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('lignes.destroy', $ligne)" :petit="false" libelle="Supprimer" :message="'Supprimer la ligne '.$ligne->numero_ligne.' ?'"/>
    </div>
</div>

<div class="grille grille--detail">
    <div>
        <section class="carte">
            <div class="carte__entete">
                <h2>Machines</h2><span class="compteur">{{ $ligne->machines->count() }}</span>
                @if (auth()->user()->aRole('OPERATEUR'))
                    <div class="actions"><a href="{{ route('machines.create', ['ligne' => $ligne->numero_ligne]) }}" class="btn btn--clair btn--petit"><x-icone nom="plus"/>Affecter une machine</a></div>
                @endif
            </div>
            <ul class="liste-simple">
                @forelse ($ligne->machines as $m)
                    <li><x-icone nom="machine" width="18" height="18" style="color:var(--encre-3)"/>{{ $m->nom }}</li>
                @empty
                    <li class="discret">Aucune machine affectée à cette ligne.</li>
                @endforelse
            </ul>
        </section>
        <section class="carte">
            <div class="carte__entete"><h2>Derniers lots produits</h2></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>Lot</th><th>Date</th><th>Produit</th></tr></thead>
                    <tbody>
                    @forelse ($ligne->lots as $lot)
                        <tr>
                            <td><a class="lien-ligne" href="{{ route('lots.show', $lot) }}">#{{ $lot->id_lot }}</a></td>
                            <td>{{ $lot->date_production->format('d/m/Y') }}</td>
                            <td>{{ $lot->produit->designation }}</td>
                        </tr>
                    @empty
                        <x-vide icone="lot" colonnes="3">Aucun lot produit sur cette ligne.</x-vide>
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
                <dt>Numéro</dt><dd>{{ $ligne->numero_ligne }}</dd>
                <dt>Atelier</dt><dd><a href="{{ route('ateliers.show', $ligne->atelier) }}">{{ $ligne->atelier->libelle }}</a></dd>
                <dt>Responsable</dt><dd>{{ $ligne->atelier->responsable->nom_complet }}</dd>
                <dt>Opérateurs nécessaires</dt><dd>{{ $ligne->nb_operateurs_necessaires }}</dd>
            </dl>
        </div>
    </section>
</div>
@endsection
