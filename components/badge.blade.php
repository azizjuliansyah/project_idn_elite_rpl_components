@props([
    'variant' => 'primary',
    'rounded' => 'md'
])

@php
$variants = [
    'primary' => 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border-blue-100/50 dark:border-blue-900/40',
    'secondary' => 'bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-400 border-gray-200 dark:border-gray-700/60',
    'success' => 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-300 border-emerald-100 dark:border-emerald-900/30',
    'danger' => 'bg-red-50 dark:bg-red-950/20 text-red-700 dark:text-red-300 border-red-100 dark:border-red-900/30',
    'warning' => 'bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-300 border-amber-100 dark:border-amber-900/30',
    'info' => 'bg-cyan-50 dark:bg-cyan-950/20 text-cyan-700 dark:text-cyan-300 border-cyan-100 dark:border-cyan-900/30',
];

$roundClasses = [
    'sm' => 'rounded-sm',
    'md' => 'rounded-md',
    'lg' => 'rounded-lg',
    'full' => 'rounded-full',
];

$variantClass = $variants[$variant] ?? $variants['primary'];
$roundClass = $roundClasses[$rounded] ?? $roundClasses['md'];
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-0.5 text-xs font-bold border inline-flex items-center gap-1 transition-all duration-150 $variantClass $roundClass"]) }}>
    {{ $slot }}
</span>
