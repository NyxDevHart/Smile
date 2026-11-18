{{-- bouton supprimer avec confirmation --}}
@props(['action', 'message' => 'Cette action est définitive.', 'titre' => 'Confirmer la suppression', 'libelle' => null, 'petit' => true])
<form method="POST" action="{{ $action }}" data-confirmer="{{ $message }}" data-titre="{{ $titre }}" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn--danger {{ $petit ? 'btn--petit' : '' }}" title="{{ $libelle ?? 'Supprimer' }}">
        <x-icone nom="corbeille"/>@if($libelle) {{ $libelle }}@endif
    </button>
</form>
