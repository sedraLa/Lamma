@props(['paginator'])

@if ($paginator->total() > 0)
    <p {{ $attributes->merge(['style' => 'font-size: 0.875rem; color: #6b7280; margin-bottom: 0.75rem;']) }}>
        عرض {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} من {{ $paginator->total() }}
    </p>
@endif
