{{-- champ avec label + erreur --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'aide' => null, 'classe' => ''])
@php
    $cle = str_replace(['[', ']'], ['.', ''], $name);
    $val = old($cle, $value instanceof \DateTimeInterface
        ? ($type === 'datetime-local' ? $value->format('Y-m-d\TH:i') : $value->format('Y-m-d'))
        : $value);
@endphp
<div class="champ {{ $classe }} @error($cle) erreur @enderror">
    <label for="{{ $name }}">{{ $label }}@if($required)<span class="requis">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" @required($required) {{ $attributes }}>{{ $val }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $val }}" @required($required) {{ $attributes }}>
    @endif
    @if ($aide)<div class="aide">{{ $aide }}</div>@endif
    @error($cle)<div class="message-erreur"><x-icone nom="erreur" width="14" height="14"/>{{ $message }}</div>@enderror
</div>
