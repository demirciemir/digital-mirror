<x-public-layout>
    <!-- Background Elements -->
    <div class="fixed inset-0 z-[1] overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[70%] h-[70%] rounded-full opacity-20 blur-[120px]" style="background: radial-gradient(circle, #3b82f6 0%, transparent 70%);"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[100px]" style="background: radial-gradient(circle, #06b6d4 0%, transparent 70%);"></div>
    </div>



    <div class="min-h-screen pt-32 pb-20 px-6 max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-6 tracking-tighter" style="font-family: var(--font-heading, 'Space Grotesk');">
                Dijital <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Ayna</span>
            </h1>
            <p class="text-lg text-slate-500 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                Platformların resmi gizlilik politikalarından derlenen verilerle arka planda nelerin takip edildiğini keşfedin. Analiz etmek istediğiniz platformu seçin.
            </p>
        </div>

        <!-- Platform Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($platforms as $platform)
                <a href="{{ route('mirror.show', $platform->slug) }}" 
                   class="group relative bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-xl border border-slate-200 dark:border-white/5 rounded-2xl p-8 hover:border-[{{ $platform->primary_color }}]/50 transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_10px_40px_-10px_{{ $platform->primary_color }}40] flex flex-col items-center justify-center text-center overflow-hidden">
                    
                    <!-- Hover Background Glow -->
                    <div class="absolute inset-0 bg-gradient-to-br from-[{{ $platform->primary_color }}]/0 to-[{{ $platform->primary_color }}]/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Platform Icon/Initial -->
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-lg overflow-hidden border border-slate-200 dark:border-white/5 group-hover:scale-110 transition-transform duration-500 relative z-10" style="background-color: {{ $platform->primary_color }}10;">
                        <img src="{{ asset('images/logos/' . $platform->slug . '.png') }}" alt="{{ $platform->name }}" class="w-full h-full object-contain p-2">
                    </div>

                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2 relative z-10" style="font-family: var(--font-heading, 'Space Grotesk');">
                        {{ $platform->name }}
                    </h3>
                    
                    <p class="text-sm text-slate-500 dark:text-gray-400 mb-6 relative z-10">
                        {{ $platform->company->name ?? 'Bağımsız Platform' }}
                    </p>

                    <div class="mt-auto pt-6 border-t border-slate-200 dark:border-white/5 w-full relative z-10 flex justify-between items-center">
                        <div class="text-left">
                            <span class="block text-xs text-slate-400 dark:text-gray-500 font-mono mb-1">TOPLANAN VERİ</span>
                            <span class="text-lg font-bold text-slate-900 dark:text-white">{{ $platform->data_points_count }} <span class="text-xs font-normal text-slate-500 dark:text-gray-400">nokta</span></span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-white/5 flex items-center justify-center group-hover:bg-[{{ $platform->primary_color }}] transition-colors duration-300">
                            <svg class="w-4 h-4 text-slate-900 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>


    </div>
</x-public-layout>
