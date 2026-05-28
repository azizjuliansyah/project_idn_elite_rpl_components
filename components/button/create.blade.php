@props([
    'size' => 'md'
])

@php
$iconSizes = [
    'xs' => 'w-3 h-3 mr-1 -ml-0.5',
    'sm' => 'w-3.5 h-3.5 mr-1.5 -ml-0.5',
    'md' => 'w-4 h-4 mr-1.5 -ml-1',
    'lg' => 'w-5 h-5 mr-2 -ml-1',
];
$iconClass = $iconSizes[$size] ?? $iconSizes['md'];
@endphp

<x-button variant="primary" :size="$size" {{ $attributes }}>
    <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
    </svg>
    {{ $slot }}
</x-button>
