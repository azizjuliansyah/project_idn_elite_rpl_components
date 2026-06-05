@props([
    'size' => 'lg', // Available sizes: sm (max-w-3xl), md (max-w-4xl), lg (max-w-7xl)
    'spacing' => 'space-y-6', // Default vertical spacing between child elements
])

@php
$sizes = [
    'sm' => 'max-w-3xl',
    'md' => 'max-w-4xl py-3',
    'lg' => 'max-w-7xl py-3',
];

$widthClass = $sizes[$size] ?? $sizes['lg'];
@endphp

<div {{ $attributes->merge(['class' => "$widthClass mx-auto px-4 sm:px-6 lg:px-8 $spacing"]) }}>
    {{ $slot }}
</div>
