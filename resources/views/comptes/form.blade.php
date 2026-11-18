@extends('layouts.app')
@php $edition = $compte->exists; @endphp
@section('titre', $edition ? 'Modifier le compte' : 'Créer un compte')
@section('fil') <a href="{{ route('comptes.index') }}">Comptes</a> <span>/</span> <span>{{ $edition ? $compte->identifiant : 'Nouveau' }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>{{ $edition ? 'Modifier le compte '.$compte->identifiant : 'Créer un compte utilisateur' }}</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ $edition ? route('comptes.update', $compte) : route('comptes.store') }}" class="formulaire">
            @csrf
            @if ($edition) @method('PUT') @endif
            <x-champ name="identifiant" label="Identifiant" :value="$compte->identifiant" required maxlength="60" autocomplete="off"/>
            <x-liste name="role" label="Rôle" required :options="\App\Models\CompteUtilisateur::ROLES" :value="$compte->role"/>
            <x-champ name="mot_de_passe" label="Mot de passe" type="password" :required="!$edition" autocomplete="new-password" :aide="$edition ? 'Laisser vide pour conserver le mot de passe actuel.' : '8 caractères minimum, avec des lettres et des chiffres.'"/>
            <x-champ name="mot_de_passe_confirmation" label="Confirmer le mot de passe" type="password" :required="!$edition" autocomplete="new-password"/>
            <x-liste name="matricule" label="Profil opérateur" vide="- Aucun -"
                :options="$operateurs->mapWithKeys(fn ($o) => [$o->matricule => $o->nom_complet.' ('.$o->matricule.')'])" :value="$compte->matricule" aide="Obligatoire pour le rôle Opérateur."/>
            <x-liste name="id_collaborateur" label="Profil responsable" vide="- Aucun -"
                :options="$collaborateurs->mapWithKeys(fn ($c) => [$c->id_collaborateur => $c->nom_complet])" :value="$compte->id_collaborateur"/>
            <div class="champ plein">
                <input type="hidden" name="actif" value="0">
                <label class="case"><input type="checkbox" name="actif" value="1" @checked(old('actif', $compte->actif))> Compte actif (autorisé à se connecter)</label>
            </div>
            <div class="formulaire__actions">
                <a href="{{ route('comptes.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">{{ $edition ? 'Enregistrer' : 'Créer le compte' }}</button>
            </div>
        </form>
    </div>
</section>
@endsection
