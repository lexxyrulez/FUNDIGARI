@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
@php($extra = match ($type) {
    'textarea' => ['rows' => 3],
    'number' => ['min' => 0, 'inputmode' => 'decimal'],
    'tel' => ['inputmode' => 'tel', 'placeholder' => '0712 345 678'],
    default => [],
})
<label>{{ $label }} @if ($hint)<small>{{ $hint }}</small>@endif
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" {{ $attributes->merge($extra) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'password')
        <input type="password" name="{{ $name }}" {{ $attributes }}>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->merge($extra) }}>
    @endif
</label>
