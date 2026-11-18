@extends('layouts.app')
@section('titre', 'Maintenance MT-'.$maintenance->id_maintenance)
@section('fil') <a href="{{ route('maintenances.index') }}">Maintenances</a> <span>/</span> <span>MT-{{ $maintenance->id_maintenance }}</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre">
        <span class="surtitre">MT-{{ $maintenance->id_maintenance }}</span>
        <h1>{{ $maintenance->machine->nom }}</h1>
        <p>Ligne {{ $maintenance->machine->numero_ligne }} - {{ $maintenance->machine->ligne->atelier->libelle }} - début le {{ $maintenance->debut->format('d/m/Y à H:i') }}</p>
    </div>
    <div class="entete__actions">
        <button type="button" class="btn btn--clair" data-imprimer><x-icone nom="imprimer"/>Imprimer</button>
        <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn--clair"><x-icone nom="horloge"/>Noter le temps</a>
        <x-supprimer :action="route('maintenances.destroy', $maintenance)" :petit="false" libelle="Supprimer" :message="'Supprimer la maintenance MT-'.$maintenance->id_maintenance.' ? Les pièces consommées seront remises en stock.'"/>
    </div>
</div>

<div class="grille grille--detail">
    <div>
        @foreach ($maintenance->interventions as $int)
            <section class="carte">
                <div class="carte__entete">
                    <x-icone nom="operateur" width="18" height="18"/>
                    <h2>{{ $int->operateur->nom_complet }}</h2><span class="ref">{{ $int->matricule }}</span>
                    <div class="actions">
                        <form method="POST" action="{{ route('interventions.destroy', $int) }}" data-confirmer="Retirer {{ $int->operateur->nom_complet }} de cette maintenance ?" data-titre="Retirer l'intervention">
                            @csrf @method('DELETE')
                            <button class="btn btn--clair btn--petit" type="submit">Retirer</button>
                        </form>
                    </div>
                </div>
                <div class="tableau-conteneur">
                    <table class="tableau">
                        <thead><tr><th>Pièce consommée</th><th class="num">Quantité</th><th class="num">Coût HT</th><th></th></tr></thead>
                        <tbody>
                        @forelse ($int->consommations as $c)
                            <tr>
                                <td><span class="ref">{{ $c->reference_piece }}</span> {{ $c->piece->libelle }}</td>
                                <td class="num">{{ $c->quantite_consommee }}</td>
                                <td class="num">{{ number_format($c->quantite_consommee * $c->piece->prix_unitaire_ht, 0, ',', ' ') }} F</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('consommations.destroy', $c) }}" data-confirmer="Annuler cette consommation ? Les pièces seront remises en stock." data-titre="Annuler la consommation" style="display:inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn--danger btn--petit" type="submit" title="Annuler"><x-icone nom="corbeille"/></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="discret">Aucune pièce consommée par cet opérateur.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>

    <div>
        <section class="carte">
            <div class="carte__entete"><h2>Résumé</h2></div>
            <div class="carte__corps">
                @php $cout = $maintenance->interventions->flatMap->consommations->sum(fn ($c) => $c->quantite_consommee * $c->piece->prix_unitaire_ht); @endphp
                <dl class="fiche">
                    <dt>Début</dt><dd>{{ $maintenance->debut->format('d/m/Y H:i') }}</dd>
                    <dt>Durée</dt><dd>@if(is_null($maintenance->duree_minutes))<span class="badge badge--info">En cours</span>@else{{ $maintenance->duree_minutes }} min @endif</dd>
                    <dt>Fin estimée</dt><dd>{{ $maintenance->duree_minutes !== null ? $maintenance->debut->copy()->addMinutes($maintenance->duree_minutes)->format('d/m/Y H:i') : '-' }}</dd>
                    <dt>Intervenants</dt><dd>{{ $maintenance->interventions->count() }}</dd>
                    <dt>Coût pièces HT</dt><dd>{{ number_format($cout, 0, ',', ' ') }} FCFA</dd>
                </dl>
            </div>
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Consommer des pièces</h2></div>
            <div class="carte__corps">
                <form method="POST" action="{{ route('consommations.store') }}">
                    @csrf
                    <x-liste name="id_intervention" label="Intervention de" required :vide="false"
                        :options="$maintenance->interventions->mapWithKeys(fn ($i) => [$i->id_intervention => $i->operateur->nom_complet])"/>
                    <div style="height:12px"></div>
                    <x-liste name="reference_piece" label="Pièce" required
                        :options="$pieces->mapWithKeys(fn ($p) => [$p->reference_piece => $p->libelle.' ('.$p->quantite_stock.' en stock)'])"/>
                    <div style="height:12px"></div>
                    <x-champ name="quantite_consommee" label="Quantité" type="number" min="1" value="1" required/>
                    <div style="height:14px"></div>
                    <button type="submit" class="btn btn--sombre btn--bloc">Consommer et décrémenter le stock</button>
                </form>
            </div>
        </section>

        <section class="carte">
            <div class="carte__entete"><h2>Associer un opérateur</h2></div>
            <div class="carte__corps">
                @if ($operateurs->isEmpty())
                    <p class="discret">Tous les opérateurs interviennent déjà.</p>
                @else
                    <form method="POST" action="{{ route('maintenances.interventions.store', $maintenance) }}" class="form-ligne">
                        @csrf
                        <x-liste name="matricule" label="Opérateur" required :options="$operateurs->mapWithKeys(fn ($o) => [$o->matricule => $o->nom_complet])"/>
                        <button type="submit" class="btn btn--clair">Associer</button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
