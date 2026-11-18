@props(['taille' => 36])
<svg width="{{ $taille }}" height="{{ $taille }}" viewBox="0 0 64 64" {{ $attributes->merge(['class' => 'logo']) }} aria-hidden="true">
    <circle cx="32" cy="32" r="30" fill="#FFC72C"/>
    <circle cx="22" cy="25" r="4.5" fill="#1d1f23"/>
    <circle cx="42" cy="25" r="4.5" fill="#1d1f23"/>
    <path d="M17 37c3.5 8 9 12 15 12s11.5-4 15-12" fill="none" stroke="#1d1f23" stroke-width="5" stroke-linecap="round"/>
</svg>
