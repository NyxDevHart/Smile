@extends('layouts.app')
@section('titre', 'Fournisseurs')
@section('fil') <span>Fournisseurs</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Fournisseurs</h1><p>Fournisseurs de pièces et historique de leurs prix d'achat.</p></div>
    <div class="entete__actions">
        <a href="{{ route('fournisseurs.historique') }}" class="btn btn--clair"><x-icone nom="historique"/>Historique des achats</a>
        <a href="{{ route('fournisseurs.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Ajouter un fournisseur</a>
    </div>
</div>
<section class="carte">
    <form class="filtres" method="GET">
        <div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" name="q" value="{{ request('q') }}" placeholder="Code ou raison sociale…"></div>
        <button class="btn btn--clair btn--petit">Filtrer</button>
    </form>
    <div class="tableau-conteneur">
        <table class="tableau">
            <thead><tr><th>Code</th><th>Raison sociale</th><th>Adresse</th><th>Téléphone</th><th class="num">Pièces</th><th class="num">Achats</th><th></th></tr></thead>
            <tbody>
            @forelse ($fournisseurs as $f)
                <tr>
                    <td><span class="ref">{{ $f->code_fournisseur }}</span></td>
                    <td><a class="lien-ligne" href="{{ route('fournisseurs.show', $f) }}">{{ $f->raison_sociale }}</a></td>
                    <td class="discret">{{ $f->adresse }}</td>
                    <td style="white-space:nowrap">{{ $f->telephone }}</td>
                    <td class="num">{{ $f->pieces_count }}</td>
                    <td class="num">{{ $f->achats_count }}</td>
                    <td class="actions">
                        <a href="{{ route('fournisseurs.show', $f) }}" class="btn btn--clair btn--petit" title="Consulter"><x-icone nom="oeil"/></a>
                        <a href="{{ route('fournisseurs.edit', $f) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        <x-supprimer :action="route('fournisseurs.destroy', $f)" :message="'Supprimer le fournisseur '.$f->raison_sociale.' ?'"/>
                    </td>
                </tr>
            @empty
                <x-vide icone="fournisseur" colonnes="7" :lien="route('fournisseurs.create')" action="Ajouter un fournisseur">Aucun fournisseur.</x-vide>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $fournisseurs->links() }}
</section>
@endsection
