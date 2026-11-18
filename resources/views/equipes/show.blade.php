@extends('layouts.app')
@section('titre', $equipe->libelle)
@section('fil') <a href="{{ route('equipes.index') }}">Équipes</a> <span>/</span> <span>{{ $equipe->libelle }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">EQ-{{ $equipe->numero_equipe }}</span><h1>{{ $equipe->libelle }}</h1></div>
    <div class="entete__actions">
        <a href="{{ route('equipes.edit', $equipe) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('equipes.destroy', $equipe)" :petit="false" libelle="Supprimer" :message="'Supprimer l\'équipe '.$equipe->libelle.' ?'"/>
    </div>
</div>
<div class="grille grille--detail">
    <section class="carte">
        <div class="carte__entete">
            <h2>Membres</h2><span class="compteur">{{ $equipe->operateurs->count() }}</span>
            <div class="actions"><a href="{{ route('operateurs.create', ['equipe' => $equipe->numero_equipe]) }}" class="btn btn--principal btn--petit"><x-icone nom="plus"/>Ajouter un opérateur</a></div>
        </div>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Matricule</th><th>Nom</th><th>Entrée</th><th></th></tr></thead>
                <tbody>
                @forelse ($equipe->operateurs as $o)
                    <tr>
                        <td><span class="ref">{{ $o->matricule }}</span></td>
                        <td><a class="lien-ligne" href="{{ route('operateurs.show', $o) }}">{{ $o->nom_complet }}</a></td>
                        <td>{{ $o->date_entree->format('d/m/Y') }}</td>
                        <td class="actions"><a href="{{ route('operateurs.show', $o) }}" class="btn btn--clair btn--petit">Réaffecter</a></td>
                    </tr>
                @empty
                    <x-vide icone="operateur" colonnes="4" :lien="route('operateurs.create', ['equipe' => $equipe->numero_equipe])" action="Ajouter un opérateur">Cette équipe n'a pas encore de membres.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="carte">
        <div class="carte__entete"><h2>Informations</h2></div>
        <div class="carte__corps">
            <dl class="fiche">
                <dt>Numéro</dt><dd>{{ $equipe->numero_equipe }}</dd>
                <dt>Libellé</dt><dd>{{ $equipe->libelle }}</dd>
                <dt>Responsable</dt><dd>{{ $equipe->responsable->nom_complet }}</dd>
            </dl>
        </div>
    </section>
</div>
@endsection
