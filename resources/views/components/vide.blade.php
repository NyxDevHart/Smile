@props(['icone' => 'boite', 'colonnes' => 1, 'lien' => null, 'action' => null])
<tr><td colspan="{{ $colonnes }}">
    <div class="vide">
        <x-icone :nom="$icone"/>
        <p>{{ $slot }}</p>
        @if ($lien && $action)
            <a href="{{ $lien }}" class="btn btn--principal btn--petit"><x-icone nom="plus"/>{{ $action }}</a>
        @endif
    </div>
</td></tr>
