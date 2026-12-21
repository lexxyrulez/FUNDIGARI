@props(['action', 'confirm', 'label' => null])
<form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}" class="no-print">
    @csrf
    @method('DELETE')
    @if ($label)
        <button class="button button-danger button-small" type="submit">{{ $label }}</button>
    @else
        <button class="icon-button" type="submit" aria-label="{{ __('Delete') }}">🗑️</button>
    @endif
</form>
