<x-public-layout>
    <div class="fixed inset-0 z-[1] overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[70%] h-[70%] rounded-full opacity-20 blur-[120px]" style="background: radial-gradient(circle, #f59e0b 0%, transparent 70%);"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[100px]" style="background: radial-gradient(circle, #d97706 0%, transparent 70%);"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 pt-32 relative z-10">
        
        <!-- Header -->
        <div class="text-center mb-16 relative">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-mono text-xs tracking-widest mb-6 uppercase">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Analiz Tamamlandı
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-6 tracking-tight" style="font-family: 'Space Grotesk', sans-serif;">
                Sadece <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">"Kabul Et"</span> Dediniz.<br/>Bakın Neler Paylaştınız.
            </h1>
            <p class="text-xl text-slate-500 dark:text-gray-400 max-w-3xl mx-auto leading-relaxed">
                Tek bir tıkla tarayıcınızın arka kapısını açtınız. İşte o saniyeler içinde toplanan ve hakkınızda fikir veren <strong class="text-slate-900 dark:text-white">Dijital İzleriniz</strong>:
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column: Raw Data -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white/80 dark:bg-[#0f172a]/80 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-3xl p-8 relative overflow-hidden">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                        <span class="p-2 bg-amber-500/10 rounded-lg text-amber-400">📱</span> Cihazınızdan Alınan Bilgiler
                    </h3>
                    
                    <div class="space-y-4 font-mono text-sm">
                        <div class="bg-black/30 p-3 rounded-lg border border-slate-200 dark:border-white/5">
                            <span class="text-slate-400 dark:text-gray-500 block text-xs mb-1">Cihaz Kimliği</span>
                            <span class="text-amber-400 break-all">{{ substr($visitor->ip_hash, 0, 32) }}...</span>
                        </div>
                        <div class="bg-black/30 p-3 rounded-lg border border-slate-200 dark:border-white/5">
                            <span class="text-slate-400 dark:text-gray-500 block text-xs mb-1">İşletim Sistemi</span>
                            <span class="text-gray-200">{{ $visitor->os }}</span>
                        </div>
                        <div class="bg-black/30 p-3 rounded-lg border border-slate-200 dark:border-white/5">
                            <span class="text-slate-400 dark:text-gray-500 block text-xs mb-1">Tarayıcı</span>
                            <span class="text-gray-200">{{ $visitor->browser }}</span>
                        </div>
                        <div class="bg-black/30 p-3 rounded-lg border border-slate-200 dark:border-white/5">
                            <span class="text-slate-400 dark:text-gray-500 block text-xs mb-1">Ekran Çözünürlüğü</span>
                            <span class="text-gray-200">{{ $visitor->screen_resolution ?? 'Bilinmiyor' }}</span>
                        </div>
                        <div class="bg-black/30 p-3 rounded-lg border border-slate-200 dark:border-white/5">
                            <span class="text-slate-400 dark:text-gray-500 block text-xs mb-1">Konum ve Dil</span>
                            <span class="text-gray-200">{{ $visitor->timezone ?? 'Bilinmiyor' }} / {{ $visitor->language }}</span>
                        </div>
                    </div>
                </div>

                <!-- Live Tracking Simulation -->
                <div class="bg-white/80 dark:bg-[#0f172a]/80 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-3xl p-8 relative overflow-hidden">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                        <span class="p-2 bg-red-500/10 rounded-lg text-red-400">📡</span> Veri Paylaşımı Başlatıldı
                    </h3>
                    
                    <div class="space-y-3 font-mono text-xs" x-data="{
                        logs: [],
                        trackers: {{ json_encode($activeTrackers) }},
                        init() {
                            this.trackers.forEach((tracker, i) => {
                                setTimeout(() => {
                                    this.logs.push(`[${new Date().toISOString().substring(11, 19)}] VERİ GÖNDERİLDİ -> ${tracker}`);
                                }, i * 600 + Math.random() * 400);
                            });
                        }
                    }">
                        <template x-for="log in logs">
                            <div class="text-amber-500/80 animate-fade-in" x-text="log"></div>
                        </template>
                        <div class="text-slate-400 dark:text-gray-500 animate-pulse mt-2">Aktarılan veriler listeleniyor...</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Inferences -->
            <div class="lg:col-span-8 space-y-6">
                
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-6 px-2 flex items-center justify-between">
                    <span>Tahmin Edilen Bilgiler</span>
                    <span class="text-xs font-mono bg-amber-500/20 text-amber-400 px-3 py-1 rounded-full border border-amber-500/30">DURUM: RİSKLİ</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($inferences as $inference)
                        <div class="bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-3xl p-8 relative hover:bg-amber-900/5 transition-all hover:border-amber-500/20 hover:-translate-y-1">
                            <h4 class="text-xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: 'Space Grotesk', sans-serif;">
                                {{ $inference['title'] }}
                            </h4>
                            <p class="text-slate-500 dark:text-gray-400 text-sm leading-relaxed">
                                {{ $inference['desc'] }}
                            </p>
                        </div>
                    @empty
                        <div class="col-span-2 bg-white/60 dark:bg-[#0f172a]/60 border border-slate-200 dark:border-white/5 rounded-3xl p-8 text-center text-slate-400 dark:text-gray-500">
                            Henüz bir bilgi toplanmadı.
                        </div>
                    @endforelse
                </div>

            </div>

        </div>

        <!-- Next Steps / Guide Section -->
        <div class="mt-24 pt-12 border-t border-slate-200 dark:border-white/5">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-8 text-center">Farkındalığınızı Artırmaya Devam Edin</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('versus') }}" class="group bg-white/40 dark:bg-[#0f172a]/40 border border-slate-200 dark:border-white/5 p-6 rounded-2xl hover:bg-blue-500/5 hover:border-blue-500/20 transition-all">
                    <div class="text-2xl mb-4">⚖️</div>
                    <h4 class="text-slate-900 dark:text-white font-bold mb-2 group-hover:text-blue-400 transition-colors">Platformları Kıyasla</h4>
                    <p class="text-slate-400 dark:text-gray-500 text-xs leading-relaxed">Popüler uygulamaların veri iştahını birbiriyle karşılaştırın.</p>
                </a>
                
                <a href="{{ route('welcome') }}" class="group bg-white/40 dark:bg-[#0f172a]/40 border border-slate-200 dark:border-white/5 p-6 rounded-2xl hover:bg-amber-500/5 hover:border-amber-500/20 transition-all">
                    <div class="text-2xl mb-4">🏔️</div>
                    <h4 class="text-slate-900 dark:text-white font-bold mb-2 group-hover:text-amber-400 transition-colors">Buzdağı Modeli</h4>
                    <p class="text-slate-400 dark:text-gray-500 text-xs leading-relaxed">Verinizin görünen ve görünmeyen kısımlarını tekrar inceleyin.</p>
                </a>

                <a href="{{ route('dashboard') }}" class="group bg-white/40 dark:bg-[#0f172a]/40 border border-slate-200 dark:border-white/5 p-6 rounded-2xl hover:bg-emerald-500/5 hover:border-emerald-500/20 transition-all">
                    <div class="text-2xl mb-4">📊</div>
                    <h4 class="text-slate-900 dark:text-white font-bold mb-2 group-hover:text-emerald-400 transition-colors">Veri Havuzu</h4>
                    <p class="text-slate-400 dark:text-gray-500 text-xs leading-relaxed">Sistemimize kayıtlı tüm platformların analizine göz atın.</p>
                </a>
            </div>
            
            <div class="mt-16 text-center">
                <div class="inline-flex items-center gap-4 px-6 py-3 rounded-full bg-black/20 border border-slate-200 dark:border-white/5 text-[10px] font-mono text-gray-600 uppercase tracking-[0.2em]">
                    <span>Analiz Durumu: Yerel</span>
                    <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                    <span>Veri Saklama: Kapalı</span>
                    <span class="w-1 h-1 rounded-full bg-gray-600"></span>
                    <span>Oturum ID: {{ substr($visitor->ip_hash, 0, 8) }}</span>
                </div>
            </div>
        </div>

    </div>
</x-public-layout>
