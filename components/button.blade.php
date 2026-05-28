@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'route' => null,
    'href' => null,
])

@php
$baseClasses = 'inline-flex items-center justify-center font-semibold rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-gray-900 active:scale-[0.98] disabled:opacity-50 disabled:pointer-events-none cursor-pointer';

$variants = [
    'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 shadow-sm shadow-blue-500/10',
    'secondary' => 'bg-gray-100 dark:bg-gray-700/60 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600/80 focus:ring-gray-500',
    'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500 shadow-sm shadow-emerald-500/10',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 shadow-sm shadow-red-500/10',
    'warning' => 'bg-amber-500 text-white hover:bg-amber-600 focus:ring-amber-500 shadow-sm shadow-amber-500/10',
    'info' => 'bg-cyan-600 text-white hover:bg-cyan-700 focus:ring-cyan-500 shadow-sm shadow-cyan-500/10',
    'back' => 'bg-gray-100 dark:bg-gray-700/60 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600/80 focus:ring-gray-500',
];

$sizes = [
    'xs' => 'px-2 py-1 text-xs',
    'sm' => 'px-3 py-1.5 text-xs',
    'md' => 'px-4 py-2 text-sm',
    'lg' => 'px-5 py-2.5 text-base',
];

$variantClass = $variants[$variant] ?? $variants['primary'];
$sizeClass = $sizes[$size] ?? $sizes['md'];

$finalHref = $href;
if ($route) {
    if (str_starts_with($route, 'http://') || str_starts_with($route, 'https://') || str_starts_with($route, '/')) {
        $finalHref = $route;
    } else {
        try {
            $finalHref = route($route);
        } catch (\InvalidArgumentException $e) {
            // Fallback to the string itself if route is not defined
            $finalHref = $route;
        }
    }
}
@endphp

@if ($finalHref)
    <a href="{{ $finalHref }}" {{ $attributes->merge(['class' => "$baseClasses $variantClass $sizeClass"]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => $type, 'class' => "$baseClasses $variantClass $sizeClass"]) }}>
        {{ $slot }}
    </button>
@endif
