@props([
    'article'
])

<a href="{{ route('guest.articles.show', $article->slug) }}" class="group bg-theme-surface border border-theme-border rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:border-blue-500/30 transition-all flex flex-col h-full cursor-pointer">
    {{-- Thumbnail & Overlay --}}
    <div class="relative h-48 bg-theme-bg overflow-hidden flex-shrink-0">
        {{-- Overlays --}}
        <div class="absolute top-3 left-3 right-3 flex justify-between items-center z-10">
            @if($article->category)
                <x-badge variant="primary" rounded="full" class="shadow-sm backdrop-blur-md bg-blue-50/90 dark:bg-blue-900/80">
                    {{ $article->category->name }}
                </x-badge>
            @else
                <x-badge variant="secondary" rounded="full" class="shadow-sm backdrop-blur-md bg-gray-50/90 dark:bg-gray-800/80">
                    Tanpa Kategori
                </x-badge>
            @endif
            <span class="bg-black/60 dark:bg-black/70 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-white/10 dark:border-gray-800 shadow-sm">
                {{ $article->created_at->format('d M Y') }}
            </span>
        </div>

        @if($article->thumbnail)
            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @else
            <div class="w-full h-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white font-bold text-xl select-none transition-transform duration-500 group-hover:scale-105">
                Artikel
            </div>
        @endif
    </div>

    {{-- Card Content --}}
    <div class="p-6 flex flex-col flex-1 space-y-4">
        <div class="flex-1 space-y-2">
            <h3 class="font-extrabold text-lg text-theme-base group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                {{ $article->title }}
            </h3>
            <p class="text-theme-muted text-sm line-clamp-3 leading-relaxed">
                {{ Str::limit(strip_tags($article->content), 120) }}
            </p>
        </div>

        {{-- Card Footer --}}
        <div class="border-t border-theme-border/60 pt-4 flex items-center justify-between">
            <span class="text-xs text-theme-muted">
                Oleh <strong class="text-theme-base font-semibold">{{ $article->user->name ?? 'Anonim' }}</strong>
            </span>
            <div class="flex items-center justify-center w-8 h-8 rounded-full bg-theme-bg text-theme-base group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </div>
        </div>
    </div>
</a>

