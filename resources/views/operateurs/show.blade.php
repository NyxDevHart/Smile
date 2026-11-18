@extends('layouts.app')
@section('titre', $operateur->nom_complet)
@section('fil') <a href="{{ route('operateurs.index') }}">Opérateurs</a> <span>/</span> <span>{{ $operateur->matricule }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $operateur->matricule }}</span><h1>{{ $operateur->nom_complet }}</h1></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('operateurs.edit', $operateur) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('operateurs.destroy', $operateur)" :petit="false" libelle="Supprimer" :message="'Supprimer l\'opérateur '.$operateur->nom_complet.' ?'"/>
    </div>
</div>
<div class="grille grille--detail">
    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Lots de production</h2><span class="compteur">{{ $operateur->lots->count() }}</span></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>Lot</th><th>Date</th><th>Produit</th><th>Ligne</th></tr></thead>
                    <tbody>
                    @forelse ($operateur->lots->sortByDesc('date_production') as $lot)
                        <tr>
                            <td><a class="lien-ligne" href="{{ route('lots.show', $lot) }}">#{{ $lot->id_lot }}</a></td>
                            <td>{{ $lot->date_production->format('d/m/Y') }}</td>
                            <td>{{ $lot->produit->designation }}</td>
                            <td><span class="ref">L-{{ $lot->numero_ligne }}</span></td>
                        </tr>
                    @empty
                        <x-vide icone="lot" colonnes="4">Aucun lot pour cet opérateur.</x-vide>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="carte">
            <div class="carte__entete"><h2>Interventions de maintenance</h2><span class="compteur">{{ $operateur->interventions->count() }}</span></div>
            <ul class="liste-simple">
                @forelse ($operateur->interventions as $i)
                    <li><x-icone nom="cle" width="18" height="18" style="color:var(--encre-3)"/>{{ $i->maintenance->machine->nom }}<span class="droite discret">{{ $i->maintenance->debut->format('d/m/Y H:i') }}</span></li>
                @empty
                    <li class="discret">Aucune intervention.</li>
                @endforelse
            </ul>
        </section>
    </div>
    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Informations</h2></div>
            <div class="carte__corps">
                <dl class="fiche">
                    <dt>Matricule</dt><dd class="mono">{{ $operateur->matricule }}</dd>
                    <dt>Nom</dt><dd>{{ $operateur->nom }}</dd>
                    <dt>Prénom</dt><dd>{{ $operateur->prenom }}</dd>
                    <dt>Entrée</dt><dd>{{ $operateur->date_entree->format('d/m/Y') }}</dd>
                    <dt>Équipe</dt><dd>{{ $operateur->equipe->libelle }}</dd>
                    <dt>Chef d'équipe</dt><dd>{{ $operateur->equipe->responsable->nom_complet }}</dd>
                </dl>
            </div>
        </section>
        <section class="carte">
            <div class="carte__entete"><h2>Assigner à une équipe</h2></div>
            <div class="carte__corps">
                <form method="POST" action="{{ route('operateurs.affecter', $operateur) }}" class="form-ligne">
                    @csrf
                    <x-liste name="numero_equipe" label="Équipe" :vide="false" :options="$equipes->mapWithKeys(fn ($e) => [$e->numero_equipe => $e->libelle])" :value="$operateur->numero_equipe"/>
                    <button type="submit" class="btn btn--sombre">Valider</button>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection
