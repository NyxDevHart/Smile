@extends('layouts.app')
@section('titre', 'Responsables')
@section('fil') <span>Responsables</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>Collaborateurs responsables</h1><p>Responsables d'ateliers et d'équipes.</p></div></div>
<div class="grille grille--detail">
    <section class="carte">
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Nom</th><th class="num">Ateliers dirigés</th><th class="num">Équipes encadrées</th><th>Compte</th><th></th></tr></thead>
                <tbody>
                @forelse ($collaborateurs as $c)
                    <tr>
                        <td><strong>{{ $c->nom_complet }}</strong></td>
                        <td class="num">{{ $c->ateliers_count }}</td>
                        <td class="num">{{ $c->equipes_count }}</td>
                        <td>{!! $c->compte ? '<span class="mono">'.e($c->compte->identifiant).'</span>' : '<span class="discret">-</span>' !!}</td>
                        <td class="actions">
                            <a href="{{ route('collaborateurs.edit', $c) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                            <x-supprimer :action="route('collaborateurs.destroy', $c)" :message="'Supprimer '.$c->nom_complet.' ?'"/>
                        </td>
                    </tr>
                @empty
                    <x-vide icone="responsable" colonnes="5">Aucun responsable.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="carte">
        <div class="carte__entete"><h2>Nouveau responsable</h2></div>
        <div class="carte__corps">
            <form method="POST" action="{{ route('collaborateurs.store') }}">
                @csrf
                <x-champ name="nom" label="Nom" required maxlength="100"/>
                <div style="height:12px"></div>
                <x-champ name="prenom" label="Prénom" required maxlength="100"/>
                <div style="height:14px"></div>
                <button type="submit" class="btn btn--sombre btn--bloc"><x-icone nom="plus"/>Ajouter</button>
            </form>
        </div>
    </section>
</div>
@endsection
