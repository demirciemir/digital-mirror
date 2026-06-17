<nav class="fixed top-0 left-0 right-0 z-[100] transition-all duration-300 w-full" 
     x-data="{ scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 30)"
     :style="scrolled ? `background: var(--dm-nav-bg); box-shadow: 0 15px 40px rgba(0,0,0,0.3); padding-top: 0.75rem; padding-bottom: 0.75rem;` : `background: var(--dm-nav-bg-transparent); padding-top: 1rem; padding-bottom: 1rem;`"
     style="view-transition-name: topnav;">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between">
            <a href="/" class="tracking-tighter flex items-center transition-transform hover:scale-105" style="font-family: var(--font-heading, 'Space Grotesk'); font-size: 1.6rem; font-weight: 800; letter-spacing: -0.03em; color: var(--dm-text);">
                Dijital Ayna
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('mirror.index') }}" class="hidden md:block px-4 py-2 text-sm font-medium text-blue-400 bg-blue-500/10 rounded-lg hover:bg-blue-500/20 hover:text-blue-300 border border-blue-500/20 transition-all shadow-[0_0_15px_rgba(59,130,246,0.1)]">Dijital Ayna</a>
                <a href="{{ route('versus') }}?a=whatsapp&b=instagram" class="hidden md:block px-4 py-2 text-sm font-medium text-purple-400 bg-purple-500/10 rounded-lg hover:bg-purple-500/20 hover:text-purple-300 border border-purple-500/20 transition-all shadow-[0_0_15px_rgba(168,85,247,0.1)]">Kıyasla</a>
                <a href="{{ route('vaka.analizi') }}" class="hidden md:block px-4 py-2 text-sm font-medium text-red-400 bg-red-500/10 rounded-lg hover:bg-red-500/20 hover:text-red-300 border border-red-500/20 transition-all shadow-[0_0_15px_rgba(239,68,68,0.1)]">Vaka Analizi</a>

                <!-- Theme Toggle Button -->
                <button @click="toggle()" class="w-9 h-9 rounded-lg flex items-center justify-center transition-all border" :class="theme === 'dark' ? 'bg-slate-100 dark:bg-white/5 border-slate-300 dark:border-white/10 hover:bg-white/10 text-yellow-400' : 'bg-black/5 border-black/10 hover:bg-black/10 text-indigo-600'" title="Tema Değiştir">
                    <template x-if="theme === 'dark'">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    </template>
                    <template x-if="theme === 'light'">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    </template>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2 text-sm font-semibold text-slate-900 dark:text-white bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg shadow-[0_0_20px_rgba(59,130,246,0.3)] hover:-translate-y-[1px] hover:shadow-[0_0_30px_rgba(59,130,246,0.5)] transition-all">Kontrol Paneli</a>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-semibold text-slate-900 dark:text-white bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg shadow-[0_0_20px_rgba(59,130,246,0.3)] hover:-translate-y-[1px] hover:shadow-[0_0_30px_rgba(59,130,246,0.5)] transition-all">Giriş</a>
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
