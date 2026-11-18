@extends('layouts.app')
@section('titre', "Modifier le type d'incident")
@section('fil') <a href="{{ route('types-incident.index') }}">Types d'incident</a> <span>/</span> <span>{{ $type->code_type }}</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><span class="surtitre">{{ $type->code_type }}</span><h1>Modifier le type d'incident</h1></div></div>
<section class="carte" style="max-width:560px">
    <div class="carte__corps">
        <form method="POST" action="{{ route('types-incident.update', $type) }}" class="formulaire">
            @csrf @method('PUT')
            <x-champ name="libelle" label="Libellé" :value="$type->libelle" required maxlength="150" classe="plein"/>
            <div class="formulaire__actions">
                <a href="{{ route('types-incident.index') }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">Enregistrer</button>
            </div>
        </form>
    </div>
</section>
@endsection
