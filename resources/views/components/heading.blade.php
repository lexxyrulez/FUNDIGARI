@props(['title', 'back' => null, 'backText' => null])
<div class="page-heading">
    <div>
        @if ($back)
            <a class="back-link no-print" href="{{ $back }}">← {{ $backText ?? __('Back') }}</a>
        @endif
        <h1>{{ $title }}</h1>
    </div>
    <div class="heading-actions no-print">{{ $slot }}</div>
</div>
