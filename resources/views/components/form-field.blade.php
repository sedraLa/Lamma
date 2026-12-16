@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false])

<div style="margin-bottom: 1rem;">
    <label for="{{ $name }}" style="display: block; margin-bottom: 0.25rem;">
        {{ $label }}@if($required)<span style="color: #dc2626;"> *</span>@endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['style' => 'width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;']) }}
        >{{ $value }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ $value }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['style' => 'width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;']) }}
        >
    @endif

    @error($name)
        <p style="color: #dc2626; font-size: 0.875rem; margin: 0.25rem 0 0;">{{ $message }}</p>
    @enderror
</div>
