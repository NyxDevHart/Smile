@extends('layouts.app')
@section('titre', "Types d'incident")
@section('fil') <a href="{{ route('incidents.index') }}">Incidents</a> <span>/</span> <span>Types</span> @endsection

@section('contenu')
<div class="entete"><div class="entete__titre"><h1>Types d'incident</h1><p>Chaque type est repéré par un code auquel est associé un libellé.</p></div></div>
<div class="grille grille--detail">
    <section class="carte">
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Code</th><th>Libellé</th><th class="num">Incidents</th><th></th></tr></thead>
                <tbody>
                @forelse ($types as $t)
                    <tr>
                        <td><span class="ref">{{ $t->code_type }}</span></td>
                        <td>{{ $t->libelle }}</td>
                        <td class="num">{{ $t->incidents_count }}</td>
                        <td class="actions">
                            <a href="{{ route('types-incident.edit', $t) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                            <x-supprimer :action="route('types-incident.destroy', $t)" :message="'Supprimer le type '.$t->libelle.' ?'"/>
                        </td>
                    </tr>
                @empty
                    <x-vide icone="etiquette" colonnes="4">Aucun type d'incident.</x-vide>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="carte">
        <div class="carte__entete"><h2>Nouveau type</h2></div>
        <div class="carte__corps">
            <form method="POST" action="{{ route('types-incident.store') }}">
                @csrf
                <x-champ name="code_type" label="Code type" required maxlength="20" placeholder="PANNE" aide="Lettres, chiffres, tirets."/>
                <div style="height:14px"></div>
                <x-champ name="libelle" label="Libellé" required maxlength="150"/>
                <div style="height:16px"></div>
                <button type="submit" class="btn btn--sombre btn--bloc"><x-icone nom="plus"/>Ajouter le type</button>
            </form>
        </div>
    </section>
</div>
@endsection
