@extends('layouts.app')
@section('titre', $piece->libelle)
@section('fil') <a href="{{ route('pieces.index') }}">Pièces</a> <span>/</span> <span>{{ $piece->reference_piece }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><span class="surtitre">{{ $piece->reference_piece }}</span><h1>{{ $piece->libelle }}</h1></div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('pieces.edit', $piece) }}" class="btn btn--clair"><x-icone nom="crayon"/>Modifier</a>
        <x-supprimer :action="route('pieces.destroy', $piece)" :petit="false" libelle="Supprimer" :message="'Supprimer la pièce '.$piece->libelle.' ?'"/>
    </div>
</div>

<div class="kpis">
    <div class="kpi {{ $piece->stockBas() ? 'kpi--alerte' : 'kpi--ok' }}"><div class="kpi__libelle">En stock</div><div class="kpi__valeur">{{ $piece->quantite_stock }}</div><div class="kpi__note">{{ $piece->stockBas() ? 'Réapprovisionnement conseillé' : 'Niveau correct' }}</div></div>
    <div class="kpi"><div class="kpi__libelle">Prix unitaire HT</div><div class="kpi__valeur">{{ number_format($piece->prix_unitaire_ht, 0, ',', ' ') }}<small>F</small></div></div>
    <div class="kpi"><div class="kpi__libelle">Dernier achat</div><div class="kpi__valeur">{{ $piece->achats->first() ? number_format($piece->achats->first()->prix_achat_unitaire, 0, ',', ' ') : '-' }}<small>{{ $piece->achats->first() ? 'F' : '' }}</small></div><div class="kpi__note">{{ $piece->achats->first()?->date_achat->format('d/m/Y') }}</div></div>
</div>

<div class="grille grille--detail">
    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Nomenclature</h2><span class="compteur">{{ $piece->composants->count() }} composant(s)</span></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>Composant</th><th style="width:220px">Quantité</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($piece->composants as $comp)
                        <tr>
                            <td><span class="ref">{{ $comp->reference_piece }}</span> <a href="{{ route('pieces.show', $comp) }}">{{ $comp->libelle }}</a></td>
                            <td>
                                <form method="POST" action="{{ route('pieces.composants.update', [$piece, $comp]) }}" class="form-ligne" style="flex-wrap:nowrap">
                                    @csrf @method('PUT')
                                    <input type="number" name="quantite_composant" value="{{ $comp->pivot->quantite_composant }}" min="1" class="saisie" style="width:80px;padding:5px 8px">
                                    <button class="btn btn--clair btn--petit" type="submit" data-libre>OK</button>
                                </form>
                            </td>
                            <td class="actions"><x-supprimer :action="route('pieces.composants.destroy', [$piece, $comp])" titre="Retirer le composant" :message="'Retirer '.$comp->libelle.' de la nomenclature ?'"/></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="discret">Pièce élémentaire (aucun composant).</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="carte__corps" style="border-top:1px solid var(--trait)">
                <form method="POST" action="{{ route('pieces.composants.store', $piece) }}" class="form-ligne">
                    @csrf
                    <x-liste name="piece_composant" label="Ajouter un composant" required :options="$autresPieces->mapWithKeys(fn ($p) => [$p->reference_piece => $p->libelle.' ('.$p->reference_piece.')'])"/>
                    <div class="champ" style="max-width:110px;min-width:90px"><label for="quantite_composant">Quantité</label><input id="quantite_composant" type="number" name="quantite_composant" value="1" min="1" required></div>
                    <button type="submit" class="btn btn--sombre">Ajouter</button>
                </form>
            </div>
            @if ($piece->composes->isNotEmpty())
                <div class="carte__corps" style="border-top:1px solid var(--trait)">
                    <span class="etiquette">Entre dans la composition de</span>
                    @foreach ($piece->composes as $parent)
                        <a href="{{ route('pieces.show', $parent) }}" class="badge badge--info badge--simple" style="text-decoration:none">{{ $parent->libelle }} × {{ $parent->pivot->quantite_composant }}</a>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Historique des prix d'achat</h2><span class="compteur">{{ $piece->achats->count() }}</span></div>
            <div class="tableau-conteneur">
                <table class="tableau">
                    <thead><tr><th>Date</th><th>Fournisseur</th><th class="num">Prix unitaire</th></tr></thead>
                    <tbody>
                    @forelse ($piece->achats as $a)
                        <tr><td>{{ $a->date_achat->format('d/m/Y') }}</td><td>{{ $a->fournisseur->raison_sociale }}</td><td class="num">{{ number_format($a->prix_achat_unitaire, 0, ',', ' ') }} F</td></tr>
                    @empty
                        <tr><td colspan="3" class="discret">Aucun achat enregistré.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="carte__corps" style="border-top:1px solid var(--trait)">
                <form method="POST" action="{{ route('pieces.prix', $piece) }}" class="form-ligne">
                    @csrf
                    <x-liste name="code_fournisseur" label="Fournisseur" required :options="$tousFournisseurs->mapWithKeys(fn ($f) => [$f->code_fournisseur => $f->raison_sociale])"/>
                    <x-champ name="date_achat" label="Date d'achat" type="date" :value="now()" required/>
                    <x-champ name="prix_achat_unitaire" label="Prix (FCFA)" type="number" min="0" step="0.01" required/>
                    <button type="submit" class="btn btn--sombre">Noter le prix</button>
                </form>
            </div>
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Dernières consommations</h2></div>
            <ul class="liste-simple">
                @forelse ($piece->consommations as $c)
                    <li>
                        <strong>−{{ $c->quantite_consommee }}</strong>
                        <span>{{ $c->intervention->maintenance->machine->nom }} - {{ $c->intervention->operateur->nom_complet }}</span>
                        <span class="droite discret">{{ $c->created_at->format('d/m/Y') }}</span>
                    </li>
                @empty
                    <li class="discret">Aucune consommation.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Mettre à jour le stock</h2></div>
            <div class="carte__corps">
                <form method="POST" action="{{ route('pieces.stock', $piece) }}">
                    @csrf
                    <x-liste name="operation" label="Opération" :vide="false" data-operation-stock
                        :options="['ajout' => 'Entrée en stock (+)', 'retrait' => 'Sortie de stock (−)', 'inventaire' => 'Inventaire (fixer la quantité)']"/>
                    <div style="height:12px"></div>
                    <x-champ name="quantite" label="Quantité" type="number" min="0" value="1" required/>
                    <div style="height:14px"></div>
                    <button type="submit" class="btn btn--sombre btn--bloc">Mettre à jour</button>
                </form>
            </div>
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Consommer la pièce</h2></div>
            <div class="carte__corps">
                @if ($interventions->isEmpty())
                    <p class="discret">Aucune intervention de maintenance récente (30 jours). <a href="{{ route('maintenances.create') }}">Déclarer une maintenance</a></p>
                @else
                    <form method="POST" action="{{ route('consommations.store') }}">
                        @csrf
                        <input type="hidden" name="reference_piece" value="{{ $piece->reference_piece }}">
                        <x-liste name="id_intervention" label="Intervention" required
                            :options="$interventions->mapWithKeys(fn ($i) => [$i->id_intervention => 'MT-'.$i->id_maintenance.' - '.$i->maintenance->machine->nom.' - '.$i->operateur->nom_complet])"/>
                        <div style="height:12px"></div>
                        <x-champ name="quantite_consommee" label="Quantité" type="number" min="1" :max="$piece->quantite_stock" value="1" required/>
                        <div style="height:14px"></div>
                        <button type="submit" class="btn btn--clair btn--bloc" @disabled($piece->quantite_stock < 1)>Consommer</button>
                    </form>
                @endif
            </div>
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Fournisseurs</h2><span class="compteur">{{ $piece->fournisseurs->count() }}</span></div>
            <ul class="liste-simple">
                @forelse ($piece->fournisseurs as $f)
                    <li>
                        <div><strong>{{ $f->raison_sociale }}</strong><div class="discret">{{ $f->telephone }}</div></div>
                        <span class="droite ref">{{ $f->code_fournisseur }}</span>
                    </li>
                @empty
                    <li class="discret">Aucun fournisseur associé.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
