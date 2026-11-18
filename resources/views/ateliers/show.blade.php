@extends('layouts.app')
@section('titre', $atelier->libelle)
@section('fil') <a href="{{ route('ateliers.index') }}">Ateliers</a> <span>/</span> <span>{{ $atelier->libelle }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">AT-{{ $atelier->numero_atelier }}</span><h1>{{ $atelier->libelle }}</h1></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('ateliers.edit', $atelier) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('ateliers.destroy', $atelier)" :petit="false" libelle="Supprimer" :message="'Supprimer l\'atelier '.$atelier->libelle.' ?'"/>
    </div>
</div>

<div class="grille grille--detail">
    <section class="carte">
        <div class="carte__entete">
            <h2>Lignes de fabrication</h2><span class="compteur">{{ $atelier->lignes->count() }}</span>
            <div class="actions"><a href="{{ route('lignes.create', ['atelier' => $atelier->numero_atelier]) }}" class="btn btn--principal btn--petit"><x-icone nom="plus"/>Ajouter une ligne</a></div>
        </div>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Ligne</th><th class="num">Opérateurs nécessaires</th><th class="num">Machines</th><th></th></tr></thead>
                <tbody>
                @forelse ($atelier->lignes as $l)
                    <tr>
                        <td><a class="lien-ligne" href="{{ route('lignes.show', $l) }}"><span class="ref">L-{{ $l->numero_ligne }}</span></a></td>
                        <td class="num">{{ $l->nb_operateurs_necessaires }}</td>
                        <td class="num">{{ $l->machines->count() }}</td>
                        <td class="actions">
                            <a href="{{ route('lignes.edit', $l) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                            <x-supprimer :action="route('lignes.destroy', $l)" :message="'Supprimer la ligne '.$l->numero_ligne.' ?'"/>
                        </td>
                    </tr>
                @empty
                    <x-vide icone="ligne" colonnes="4" :lien="route('lignes.create', ['atelier' => $atelier->numero_atelier])" action="Ajouter une ligne">Aucune ligne pour cet atelier.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="carte">
        <div class="carte__entete"><h2>Informations</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Numéro</dt><dd>{{ $atelier->numero_atelier }}</dd>
                <dt>Libellé</dt><dd>{{ $atelier->libelle }}</dd>
                <dt>Responsable</dt><dd>{{ $atelier->responsable->nom_complet }}</dd>
                <dt>Lignes</dt><dd>{{ $atelier->lignes->count() }}</dd>
                <dt>Créé le</dt><dd>{{ $atelier->created_at?->format('d/m/Y') ?? '-' }}</dd>
            </dl>
            @if ($atelier->lignes->count() < 2)
                <div class="encart encart--alerte mt"><x-icone nom="info"/>Selon le modèle, un atelier comporte au moins deux lignes de fabrication.</div>
            @endif
        </div>
    </section>
</div>
@endsection
