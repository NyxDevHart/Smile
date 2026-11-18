@extends('layouts.app')
@php
    $edition = $lot->exists;
    $choisis = collect(old('operateurs', $edition ? $lot->operateurs->pluck('matricule')->all() : []));
@endphp
@section('titre', $edition ? 'Modifier le lot' : 'Enregistrer un lot')
@section('fil') <a href="{{ route('lots.index') }}">Lots</a> <span>/</span> <span>{{ $edition ? 'Lot #'.$lot->id_lot : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier le lot #'.$lot->id_lot : 'Enregistrer un lot de production' }}</h1></div></div>
<section class="carte" style="max-width:900px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('lots.update', $lot) : route('lots.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="date_production" label="Date de production" type="date" :value="$lot->date_production" required/>
            <x-liste name="numero_ligne" label="Ligne de production" required
                :options="$lignes->mapWithKeys(fn ($l) => [$l->numero_ligne => 'Ligne '.$l->numero_ligne.' - '.$l->atelier->libelle])" :value="$lot->numero_ligne"/>
            <x-liste name="reference_produit" label="Produit fabriqué" classe="plein" required
                :options="$produits->mapWithKeys(fn ($p) => [$p->reference_produit => $p->designation.' ('.$p->reference_produit.')'])" :value="$lot->reference_produit"/>

            <div class="champ plein @error('operateurs') erreur @enderror">
                <div class="form-ligne" style="margin-bottom:8px;align-items:center">
                    <span class="etiquette" style="margin:0">Opérateurs ayant œuvré sur le lot<span class="requis" style="color:var(--danger)">*</span></span>
                    <span class="discret" data-compter-choix="#choix-operateurs"></span>
                    <input type="search" class="saisie-filtre" placeholder="Filtrer…" data-filtre-choix="#choix-operateurs" style="margin-left:auto;max-width:220px;padding:6px 10px;font-size:13px">
                </div>
                <div class="choix-multiple" id="choix-operateurs">
                    @foreach ($operateurs as $o)
                        <label><input type="checkbox" name="operateurs[]" value="{{ $o->matricule }}" @checked($choisis->contains($o->matricule))>{{ $o->nom_complet }}<span class="discret mono">{{ $o->matricule }}</span></label>
                    @endforeach
                </div>
                @error('operateurs')<div class="message-erreur">{{ $message }}</div>@enderror
            </div>

            <div class="formulaire__actions">
                <a href="{{ $edition ? route('lots.show', $lot) : route('lots.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Enregistrer le lot' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
