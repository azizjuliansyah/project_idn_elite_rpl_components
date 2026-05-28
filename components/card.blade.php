@props(['padding' => 'p-6'])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 dark:border-gray-700/50']) }}>
    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</div>
