@props([
    'align' => 'left',
    'actions' => false
])

@php
$alignment = match ($align) {
    'center' => 'text-center',
    'right' => 'text-right',
    default => 'text-left',
};
@endphp

<td {{ $attributes->merge(['class' => "px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300 $alignment"]) }}>
    @if($actions)
        <div class="flex justify-center items-center gap-2">
            {{ $slot }}
        </div>
    @else
        {{ $slot }}
    @endif
</td>
