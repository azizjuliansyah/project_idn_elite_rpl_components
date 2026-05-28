@props([
    'size' => 'md',
    'route' => null,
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

<x-button variant="back" :size="$size" :route="$route" {{ $attributes }}>
    <svg class="{{ $iconClass }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    {{ $slot->isEmpty() ? __('Kembali') : $slot }}
</x-button>
