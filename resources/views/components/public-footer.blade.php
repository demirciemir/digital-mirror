<footer class="py-10 relative z-10 w-full mt-auto backdrop-blur-sm" style="border-top: 1px solid var(--dm-border); background: var(--dm-footer-bg);">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="text-xl font-bold tracking-tighter" style="font-family: var(--font-heading, 'Space Grotesk'); letter-spacing: -0.02em; color: var(--dm-text);">
                Dijital Ayna
            </div>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="/#nasil-calisir" class="text-sm transition-colors" style="color: var(--dm-text-secondary);" onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text')" onmouseout="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text-secondary')">Nasıl Çalışır?</a>
                <a href="/#veri-ekonomisi" class="text-sm transition-colors" style="color: var(--dm-text-secondary);" onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text')" onmouseout="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text-secondary')">Veri Ekonomisi</a>
                @guest
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="text-sm transition-colors" style="color: var(--dm-text-secondary);" onmouseover="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text')" onmouseout="this.style.color=getComputedStyle(document.documentElement).getPropertyValue('--dm-text-secondary')">Giriş Yap</a>
                    @endif
                @endguest
            </div>
            <p class="text-xs text-center sm:text-right" style="color: var(--dm-text-muted);">
                <a href="https://www.linkedin.com/in/emir-demirci/" target="_blank" rel="noopener noreferrer" class="font-semibold border-b border-dashed pb-[2px] transition-all hover:text-blue-500 hover:border-blue-500" style="color: var(--dm-text-secondary); border-color: var(--dm-border-hover);">Emir Demirci</a> tarafından geliştirilmiştir. Bir Farkındalık Projesi &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</footer>
