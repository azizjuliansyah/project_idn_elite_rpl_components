@props([
    'id' => 'delete_modal',
    'title' => 'Konfirmasi Hapus',
    'formId' => 'delete_form',
    'itemNameId' => 'delete_item_name',
    'warning' => null,
    'maxWidth' => 'sm'
])

<x-custom-modal :id="$id" :maxWidth="$maxWidth">
    <x-modal.header :id="$id" :title="$title" />

    <x-modal.body>
        <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
            @if ($slot->isEmpty())
                Yakin ingin menghapus data ini?
            @else
                {{ $slot }}
            @endif

            @if($itemNameId)
                <span id="{{ $itemNameId }}" class="font-bold text-gray-900 dark:text-white"></span>
            @endif
        </p>

        @if($warning)
            <p class="text-xs text-red-500 mt-2.5 font-semibold bg-red-50 dark:bg-red-950/20 border border-red-100 dark:border-red-900/30 px-3 py-2.5 rounded-lg flex items-start gap-1.5 leading-relaxed">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>
                    <strong>Peringatan!</strong> {{ $warning }}
                </span>
            </p>
        @endif
    </x-modal.body>

    <x-modal.footer>
        <x-button type="button" onclick="closeModal('{{ $id }}')" variant="secondary">
            Batal
        </x-button>
        <form id="{{ $formId }}" action="" method="POST" class="m-0">
            @csrf
            @method('delete')
            <x-button type="submit" variant="danger">
                Ya, Hapus
            </x-button>
        </form>
    </x-modal.footer>
</x-custom-modal>
