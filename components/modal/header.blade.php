@props(['id', 'title' => null])

<div {{ $attributes->merge(['class' => 'flex justify-between items-center px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/10']) }}>
    @if($title)
        <h3 class="text-base font-bold text-gray-900 dark:text-gray-100">{{ $title }}</h3>
    @else
        <div class="text-base font-bold text-gray-900 dark:text-gray-100">
            {{ $slot }}
        </div>
    @endif
    
    @if(isset($id))
        <button type="button" onclick="closeModal('{{ $id }}')" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-all p-1.5 hover:bg-gray-100 dark:hover:bg-gray-700/80 rounded-lg cursor-pointer">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
