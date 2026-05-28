@props([
    'article'
])

<div class="bg-theme-surface border border-theme-border rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col h-full">
    {{-- Thumbnail --}}
    <div class="relative h-48 bg-theme-bg overflow-hidden flex-shrink-0">
        @if($article->thumbnail)
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover" />
        @else
            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white font-bold text-xl select-none">
                Artikel
            </div>
        @endif
    </div>

    {{-- Card Content --}}
    <div class="p-6 flex flex-col flex-1 space-y-4">
        <div class="flex items-center gap-2">
            @if($article->category)
                <x-badge variant="primary">
                    {{ $article->category->name }}
                </x-badge>
            @else
                <span class="text-xs text-theme-muted">Tanpa Kategori</span>
            @endif
        </div>

        <div class="flex-1 space-y-2">
            <h3 class="font-extrabold text-lg text-theme-base line-clamp-2 leading-snug">
                {{ $article->title }}
            </h3>
            <p class="text-theme-muted text-sm line-clamp-3 leading-relaxed">
                {{ Str::limit(strip_tags($article->content), 120) }}
            </p>
        </div>

        {{-- Card Footer --}}
        <div class="border-t border-theme-border/60 pt-4 flex flex-col gap-3">
            <div class="flex justify-between items-center text-xs text-theme-muted">
                <span>
                    Oleh <strong class="text-theme-base font-semibold">{{ $article->user->name ?? 'Anonim' }}</strong>
                </span>
                <span>
                    {{ $article->created_at->format('d M Y') }}
                </span>
            </div>
            <a href="{{ route('guest.articles.show', $article->slug) }}" class="w-full text-center py-2 rounded-lg bg-theme-bg hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-900/20 dark:hover:text-blue-400 text-sm font-bold text-theme-base transition-all select-none">
                Baca Selengkapnya
            </a>
        </div>
    </div>
</div>
