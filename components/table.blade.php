<div class="overflow-x-auto w-full rounded-xl border border-gray-200/60 dark:border-gray-700/60 shadow-sm">
    <table {{ $attributes->merge(['class' => 'w-full text-sm text-left text-gray-700 dark:text-gray-300 divide-y divide-gray-200 dark:divide-gray-700/80 bg-white dark:bg-gray-800']) }}>
        {{ $slot }}
    </table>
</div>
