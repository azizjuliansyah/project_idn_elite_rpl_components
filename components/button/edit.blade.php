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

<x-button variant="warning" :size="$size" {{ $attributes }}>
    <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
    </svg>
    {{ $slot }}
</x-button>
