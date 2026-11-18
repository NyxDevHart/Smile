@extends('layouts.app')
@section('titre', $fournisseur->raison_sociale)
@section('fil') <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a> <span>/</span> <span>{{ $fournisseur->code_fournisseur }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $fournisseur->code_fournisseur }}</span><h1>{{ $fournisseur->raison_sociale }}</h1><p>{{ $fournisseur->adresse }} - {{ $fournisseur->telephone }}</p></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('fournisseurs.destroy', $fournisseur)" :petit="false" libelle="Supprimer" :message="'Supprimer le fournisseur '.$fournisseur->raison_sociale.' ?'"/>
    </div>
</div>
<div class="grille grille--detail">
    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Pièces proposées</h2><span class="compteur">{{ $fournisseur->pieces->count() }}</span></div>
            <ul class="liste-simple">
                @forelse ($fournisseur->pieces as $p)
                    <li>
                        <span class="ref">{{ $p->reference_piece }}</span>{{ $p->libelle }}
                        <span class="droite">
                            <x-supprimer :action="route('fournisseurs.pieces.destroy', [$fournisseur, $p])" titre="Dissocier la pièce" :message="'Dissocier '.$p->libelle.' de ce fournisseur ?'"/>
                        </span>
                    </li>
                @empty
                    <li class="discret">Aucune pièce associée.</li>
                @endforelse
            </ul>
            @if ($piecesDispo->isNotEmpty())
            <div class="carte__corps" style="border-top:1px solid var(--trait)">
                <form method="POST" action="{{ route('fournisseurs.pieces.store', $fournisseur) }}" class="form-ligne">
                    @csrf
                    <x-liste name="reference_piece" label="Associer une pièce" required :options="$piecesDispo->mapWithKeys(fn ($p) => [$p->reference_piece => $p->libelle.' ('.$p->reference_piece.')'])"/>
                    <button type="submit" class="btn btn--sombre"><x-icone nom="lien"/>Associer</button>
                </form>
            </div>
            @endif
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Historique des achats</h2><span class="compteur">{{ $fournisseur->achats->count() }}</span></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>Date</th><th>Pièce</th><th class="num">Prix unitaire</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($fournisseur->achats as $a)
                        <tr>
                            <td>{{ $a->date_achat->format('d/m/Y') }}</td>
                            <td><span class="ref">{{ $a->reference_piece }}</span> {{ $a->piece->libelle }}</td>
                            <td class="num">{{ number_format($a->prix_achat_unitaire, 0, ',', ' ') }} F</td>
                            <td class="actions"><x-supprimer :action="route('achats.destroy', $a)" :message="'Supprimer cet achat de l\'historique ?'"/></td>
                        </tr>
                    @empty
                        <x-vide icone="historique" colonnes="4">Aucun achat enregistré.</x-vide>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <section class="carte">
        <div class="carte__entete"><h2>Noter un prix d'achat</h2></div>
        <div class="carte__corps">
            <form method="POST" action="{{ route('fournisseurs.achats.store', $fournisseur) }}">
                @csrf
                <x-liste name="reference_piece" label="Pièce" required
                    :options="\App\Models\Piece::orderBy('libelle')->get()->mapWithKeys(fn ($p) => [$p->reference_piece => $p->libelle])"/>
                <div style="height:12px"></div>
                <x-champ name="date_achat" label="Date d'achat" type="date" :value="now()" required/>
                <div style="height:12px"></div>
                <x-champ name="prix_achat_unitaire" label="Prix d'achat unitaire (FCFA)" type="number" min="0" step="0.01" required/>
                <div style="height:14px"></div>
                <button type="submit" class="btn btn--sombre btn--bloc">Mémoriser le prix</button>
            </form>
        </div>
    </section>
</div>
@endsection
