@props([
    'id',
    'maxWidth' => 'md'
])

@php
$maxWidthClass = match ($maxWidth) {
    'sm' => 'max-w-sm',
    'md' => 'max-w-md',
    'lg' => 'max-w-lg',
    'xl' => 'max-w-xl',
    '2xl' => 'max-w-2xl',
    default => 'max-w-md',
};
@endphp

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-[2px] transition-all duration-200 opacity-0 modal-overlay" onclick="if (event.target === this) closeModal('{{ $id }}')">
    <!-- Modal content container -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full {{ $maxWidthClass }} mx-4 overflow-hidden border border-gray-100/80 dark:border-gray-700/60 transform transition-all duration-200 scale-95 opacity-0 modal-content">
        {{ $slot }}
    </div>
</div>

@once
<script>
    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;

        el.classList.remove('hidden');
        el.classList.add('flex');

        // Force reflow
        el.offsetHeight;

        // Fade in overlay backdrop
        el.classList.remove('opacity-0');
        el.classList.add('opacity-100');

        // Scale and fade in content
        const content = el.querySelector('.modal-content');
        if (content) {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;

        // Fade out overlay backdrop
        el.classList.remove('opacity-100');
        el.classList.add('opacity-0');

        // Scale and fade out content
        const content = el.querySelector('.modal-content');
        if (content) {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
        }

        // Hide element after transition finishes
        setTimeout(() => {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }, 200);
    }

    // Auto-bind click events for elements with data-modal-target or data-modal-close
    document.addEventListener('click', function(e) {
        // Handle trigger buttons
        const trigger = e.target.closest('[data-modal-target]');
        if (trigger) {
            e.preventDefault();
            const targetId = trigger.getAttribute('data-modal-target');
            const modal = document.getElementById(targetId);
            if (!modal) return;

            // 1. Auto-fill inputs/textareas/selects based on data-fill-*
            Array.from(trigger.attributes).forEach(attr => {
                if (attr.name.startsWith('data-fill-')) {
                    const fieldName = attr.name.replace('data-fill-', '');
                    const fieldValue = attr.value;
                    const field = modal.querySelector(`[name="${fieldName}"], #${fieldName}`);
                    if (field) {
                        field.value = fieldValue;
                    }
                }
            });

            // 2. Auto-set form action if data-form-action is set
            const formAction = trigger.getAttribute('data-form-action');
            if (formAction) {
                const form = modal.querySelector('form');
                if (form) {
                    form.action = formAction;
                }
            }

            // 3. Auto-set text contents if data-text-* is set
            Array.from(trigger.attributes).forEach(attr => {
                if (attr.name.startsWith('data-text-')) {
                    const textId = attr.name.replace('data-text-', '');
                    const textValue = attr.value;
                    const textEl = modal.querySelector(`#${textId}, .${textId}`);
                    if (textEl) {
                        textEl.textContent = textValue;
                    }
                }
            });

            openModal(targetId);
        }

        // Handle dismiss buttons
        const dismiss = e.target.closest('[data-modal-close]');
        if (dismiss) {
            e.preventDefault();
            const targetId = dismiss.getAttribute('data-modal-close') || dismiss.closest('.modal-overlay')?.id;
            if (targetId) closeModal(targetId);
        }
    });
</script>
@endonce
