{{-- select, options = [valeur => libelle] --}}
@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'vide' => '- Choisir -', 'aide' => null, 'classe' => ''])
@php $val = (string) old($name, $value); @endphp
<div class="champ {{ $classe }} @error($name) erreur @enderror">
    <label for="{{ $name }}">{{ $label }}@if($required)<span class="requis">*</span>@endif</label>
    <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes }}>
        @if ($vide !== false)<option value="">{{ $vide }}</option>@endif
        @foreach ($options as $cle => $libelle)
            <option value="{{ $cle }}" @selected($val !== '' && $val === (string) $cle)>{{ $libelle }}</option>
        @endforeach
    </select>
    @if ($aide)<div class="aide">{{ $aide }}</div>@endif
    @error($name)<div class="message-erreur"><x-icone nom="erreur" width="14" height="14"/>{{ $message }}</div>@enderror
</div>
