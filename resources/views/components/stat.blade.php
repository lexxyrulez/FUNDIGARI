@props(['label'])
<div {{ $attributes->class('stat') }}><span>{{ $label }}</span><strong>{{ $slot }}</strong></div>
