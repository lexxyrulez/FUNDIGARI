@props(['name', 'label', 'options', 'value' => null, 'empty' => null, 'hint' => null])
<label>{{ $label }} @if ($hint)<small>{{ $hint }}</small>@endif
    <select name="{{ $name }}" {{ $attributes }}>
        @if ($empty !== null)
            <option value="">{{ $empty }}</option>
        @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
</label>
