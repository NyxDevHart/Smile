@extends('layouts.app')
@section('titre', 'Noter le temps de maintenance')
@section('fil') <a href="{{ route('maintenances.index') }}">Maintenances</a> <span>/</span> <a href="{{ route('maintenances.show', $maintenance) }}">MT-{{ $maintenance->id_maintenance }}</a> <span>/</span> <span>Temps</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><span class="surtitre">MT-{{ $maintenance->id_maintenance }}</span><h1>Noter date/heure et durée</h1></div></div>
<section class="carte" style="max-width:760px">
    <div class="carte__corps">
        <form method="POST" action="{{ route('maintenances.update', $maintenance) }}" class="formulaire">
            @csrf @method('PUT')
            <x-liste name="id_machine" label="Machine" classe="plein" required
                :options="$machines->mapWithKeys(fn ($m) => [$m->id_machine => $m->nom.' - ligne '.$m->numero_ligne])" :value="$maintenance->id_machine"/>
            <x-champ name="debut" label="Date et heure de début" type="datetime-local" :value="$maintenance->debut" required/>
            <x-champ name="duree_minutes" label="Durée (minutes)" type="number" min="0" :value="$maintenance->duree_minutes" data-minutes/>
            <div class="formulaire__actions">
                <a href="{{ route('maintenances.show', $maintenance) }}" class="btn btn--clair">Annuler</a>
                <button type="submit" class="btn btn--sombre">Enregistrer</button>
            </div>
        </form>
    </div>
</section>
@endsection
