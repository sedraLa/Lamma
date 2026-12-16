@props(['type' => 'success', 'message'])

@php
$colors = [
    'success' => 'color: #166534; background: #dcfce7; border-color: #bbf7d0;',
    'error'   => 'color: #991b1b; background: #fee2e2; border-color: #fecaca;',
    'info'    => 'color: #1e40af; background: #dbeafe; border-color: #bfdbfe;',
];
$style = $colors[$type] ?? $colors['info'];
@endphp

<div {{ $attributes->merge(['style' => "padding: 0.75rem 1rem; border: 1px solid; border-radius: 4px; margin-bottom: 1rem; {$style}"]) }}>
    {{ $message }}
</div>
