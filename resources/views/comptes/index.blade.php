@extends('layouts.app')
@section('titre', 'Comptes utilisateurs')
@section('fil') <span>Comptes utilisateurs</span> @endsection

@section('contenu')
<div class="entete">
    <div class="entete__titre"><h1>Comptes utilisateurs</h1><p>Les inscriptions en attente s'affichent en premier.</p></div>
    <div class="entete__actions"><a href="{{ route('comptes.create') }}" class="btn btn--principal"><x-icone nom="plus"/>Créer un compte</a></div>
</div>
<section class="carte">
    <div class="filtres"><div class="recherche"><x-icone nom="recherche"/><input class="saisie-filtre" type="search" placeholder="Filtrer les comptes…" data-filtre-tableau="#tableau-comptes"></div></div>
    <div class="tableau-conteneur">
        <table class="tableau" id="tableau-comptes">
            <thead><tr><th>Identifiant</th><th>Rôle</th><th>Profil lié</th><th>État</th><th></th></tr></thead>
            <tbody>
            @foreach ($comptes as $c)
                <tr>
                    <td><span class="mono">{{ $c->identifiant }}</span> @if($c->is(auth()->user()))<span class="badge badge--accent badge--simple">vous</span>@endif</td>
                    <td>{{ $c->libelleRole() }}</td>
                    <td>
                        @if ($c->operateur) Opérateur - {{ $c->operateur->nom_complet }}
                        @elseif ($c->collaborateur) Responsable - {{ $c->collaborateur->nom_complet }}
                        @else <span class="discret">-</span> @endif
                    </td>
                    <td>@if($c->actif)<span class="badge badge--ok">Actif</span>@else<span class="badge badge--alerte">En attente</span>@endif</td>
                    <td class="actions">
                        @unless ($c->actif)
                            <form method="POST" action="{{ route('comptes.activer', $c) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn--principal btn--petit">Activer</button>
                            </form>
                        @endunless
                        <a href="{{ route('comptes.edit', $c) }}" class="btn btn--clair btn--petit" title="Modifier"><x-icone nom="crayon"/></a>
                        @unless ($c->is(auth()->user()))
                            <x-supprimer :action="route('comptes.destroy', $c)" :message="'Supprimer le compte '.$c->identifiant.' ?'"/>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
