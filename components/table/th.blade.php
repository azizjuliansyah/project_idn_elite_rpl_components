@props(['align' => 'left'])

@php
$alignment = match ($align) {
    'center' => 'text-center',
    'right' => 'text-right',
    default => 'text-left',
};
@endphp

<th {{ $attributes->merge(['class' => "px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 $alignment"]) }}>
    {{ $slot }}
</th>
