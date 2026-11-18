<div class="flashs" role="status" aria-live="polite">
    @foreach (['succes' => 'ok', 'erreur' => 'erreur', 'info' => 'info'] as $type => $icone)
        @if (session($type))
            <div class="flash flash--{{ $type }}">
                <x-icone :nom="$icone"/>
                <span>{{ session($type) }}</span>
                <button type="button" class="flash__fermer" aria-label="Fermer">×</button>
            </div>
        @endif
    @endforeach
    @if ($errors->any() && ! request()->routeIs('login'))
        <div class="flash flash--erreur">
            <x-icone nom="erreur"/>
            <span>Informations incomplètes ou invalides : corrigez les champs indiqués.</span>
            <button type="button" class="flash__fermer" aria-label="Fermer">×</button>
        </div>
    @endif
</div>
