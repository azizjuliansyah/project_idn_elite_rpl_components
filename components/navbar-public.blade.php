<nav class="bg-theme-surface border-b border-theme-border shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-3">
                {{-- Logo / Brand --}}
                <a href="{{ url('/') }}" class="font-bold text-xl text-blue-600 dark:text-blue-400 tracking-tight hover:opacity-90 transition-opacity">
                    Portal Jurnal
                </a>
            </div>
            
            {{-- Auth Links --}}
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm font-semibold bg-blue-600 text-white px-3.5 py-2 rounded-lg hover:bg-blue-700 transition-all shadow-sm">
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>
