@extends('layouts.app')
@php $choisis = collect(old('operateurs', $matriculeConnecte ? [$matriculeConnecte] : [])); @endphp
@section('titre', 'Déclarer une maintenance')
@section('fil') <a href="{{ route('maintenances.index') }}">Maintenances</a> <span>/</span> <span>Déclarer</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>Déclarer une maintenance</h1><p>Les pièces consommées s'ajoutent ensuite depuis la fiche de la maintenance.</p></div></div>
<section class="carte" style="max-width:900px">
    <div class="carte__corps">
        <form method="POST" action="{{ route('maintenances.store') }}" class="formulaire">
            @csrf
            <x-liste name="id_machine" label="Machine" classe="plein" required
                :options="$machines->mapWithKeys(fn ($m) => [$m->id_machine => $m->nom.' - ligne '.$m->numero_ligne])" :value="$maintenance->id_machine"/>
            <x-champ name="debut" label="Date et heure de début" type="datetime-local" :value="$maintenance->debut" required/>
            <x-champ name="duree_minutes" label="Durée (minutes)" type="number" min="0" aide="Laissez vide si la maintenance est en cours." data-minutes/>

            <div class="champ plein @error('operateurs') erreur @enderror">
                <div class="form-ligne" style="margin-bottom:8px;align-items:center">
                    <span class="etiquette" style="margin:0">Opérateurs intervenant<span style="color:var(--danger)">*</span></span>
                    <span class="discret" data-compter-choix="#choix-op"></span>
                    <input type="search" class="saisie-filtre" placeholder="Filtrer…" data-filtre-choix="#choix-op" style="margin-left:auto;max-width:220px;padding:6px 10px;font-size:13px">
                </div>
                <div class="choix-multiple" id="choix-op">
                    @foreach ($operateurs as $o)
                        <label><input type="checkbox" name="operateurs[]" value="{{ $o->matricule }}" @checked($choisis->contains($o->matricule))>{{ $o->nom_complet }}<span class="discret mono">{{ $o->matricule }}</span></label>
                    @endforeach
                </div>
                @error('operateurs')<div class="message-erreur">{{ $message }}</div>@enderror
            </div>
            <div class="formulaire__actions">
                <a href="{{ route('maintenances.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">Déclarer la maintenance</button>
            </div>
        </form>
    </div>
</section>
@endsection
