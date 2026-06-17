<x-public-layout>
    <style>
        .hero-title .highlight {
            background: linear-gradient(135deg, #6366f1, #0ea5e9, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
        }

        .iceberg-container {
            position: relative;
            height: 600px;
            width: 100%;
            background: linear-gradient(180deg, #0a0a1a 0%, #050510 100%);
            border-radius: 32px;
            overflow: hidden;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }

        .iceberg-water-line {
            position: absolute;
            top: 40%;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(59, 130, 246, 0.3);
            z-index: 10;
        }
    </style>

    <!-- Hero Section -->
    <header class="relative pt-48 pb-32 px-6 overflow-hidden">
        <!-- Vibrant Background Effects (Static) -->
        <div class="fixed inset-0 z-[-1] pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[70%] h-[70%] rounded-full opacity-20 blur-[120px]" style="background: radial-gradient(circle, #6366f1 0%, transparent 70%);"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[100px]" style="background: radial-gradient(circle, #10b981 0%, transparent 70%);"></div>
        </div>

        <div class="max-w-7xl mx-auto text-center relative z-10" style="animation: smoothOpen 0.8s ease-out forwards;">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-slate-300 dark:border-white/10 bg-slate-100 dark:bg-white/5 text-blue-300 text-xs font-bold tracking-widest uppercase mb-8 backdrop-blur-md shadow-xl">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                Dijital Şeffaflık Analizi
            </div>
            
            <h1 class="text-5xl md:text-7xl font-black tracking-tightest leading-[0.95] mb-10" style="font-family: var(--font-heading);">
                VERİNİZİN<br/>
                <span class="highlight">GÖRÜNMEZ</span><br/>
                YANSIMASI
            </h1>
            
            <p class="text-xl md:text-3xl text-slate-500 dark:text-gray-400 max-w-4xl mx-auto font-light leading-tight opacity-80">
                Dijital ayak izinizin sadece yüzeyini değil, derinliklerdeki yansımasını keşfedin. <br class="hidden md:block" /> Platformların hakkınızda bildiği gerçeklerle yüzleşme zamanı.
            </p>
        </div>
    </header>

    <!-- Stats Cards Section -->
    <div class="max-w-7xl mx-auto px-6 mb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 border-t-2 border-blue-500/50 relative overflow-hidden group hover:bg-blue-500/5 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 h-20 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                <div class="text-4xl font-bold text-slate-900 dark:text-white mb-2" style="font-family: var(--font-heading);">5,000+</div>
                <div class="text-[10px] text-blue-400 font-bold uppercase tracking-[0.2em] mb-4">Veri Noktası</div>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Meta ve Google gibi devlerin tek bir kullanıcı hakkında topladığı bağımsız değişken sayısı. Her adımınız bir veri noktasıdır.</p>
            </div>
            
            <div class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 border-t-2 border-amber-500/50 relative overflow-hidden group hover:bg-amber-500/5 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
                <div class="text-4xl font-bold text-slate-900 dark:text-white mb-2" style="font-family: var(--font-heading);">0.3 sn</div>
                <div class="text-[10px] text-amber-400 font-bold uppercase tracking-[0.2em] mb-4">Profilleme Hızı</div>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Algoritmaların bir reklamı size göstermeden önce psikolojik profilinizi analiz etme süresi. Sizi sizden hızlı tanırlar.</p>
            </div>

            <div class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 border-t-2 border-emerald-500/50 relative overflow-hidden group hover:bg-emerald-500/5 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                <div class="text-4xl font-bold text-slate-900 dark:text-white mb-2" style="font-family: var(--font-heading);">%100</div>
                <div class="text-[10px] text-emerald-400 font-bold uppercase tracking-[0.2em] mb-4">Şeffaf Analiz</div>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Platformların kendi gizlilik sözleşmelerinden alınan gerçek verilerle şeffaf analiz. Tahmin değil, doğrudan beyan.</p>
            </div>

            <div class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 border-t-2 border-purple-500/50 relative overflow-hidden group hover:bg-purple-500/5 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-20 h-20 bg-purple-500/10 rounded-full blur-2xl group-hover:bg-purple-500/20 transition-all"></div>
                <div class="text-4xl font-bold text-slate-900 dark:text-white mb-2" style="font-family: var(--font-heading);">12+ Dev</div>
                <div class="text-[10px] text-purple-400 font-bold uppercase tracking-[0.2em] mb-4">Dev Platform</div>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">WhatsApp'tan TikTok'a, verilerinizin çapraz sorgulandığı ana akım platform ağı. Kaçışın olmadığı bir dijital çember.</p>
            </div>
        </div>
    </div>

    <!-- Awareness Section: The Iceberg Model -->
    <section id="farkindalik" class="max-w-7xl mx-auto px-6 mb-32 scroll-mt-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl md:text-5xl font-bold mb-8 tracking-tight" style="font-family: var(--font-heading);">
                    Veri Bir <span class="text-blue-400">Buzdağıdır</span>
                </h2>
                <div class="space-y-6 text-lg text-slate-500 dark:text-gray-400 leading-relaxed">
                    <p>
                        Bir uygulamayı kullanırken paylaştığınızı düşündüğünüz veriler (beğeniler, yorumlar, fotoğraflar) sadece buzdağının suyun üstünde kalan kısmıdır.
                    </p>
                    <div class="bg-blue-500/5 border-l-4 border-blue-500 p-6 my-8 rounded-r-xl">
                        <p class="text-slate-900 dark:text-white italic">
                            "Gerçek profiliniz, sizin bilerek vermediğiniz, ancak sistemin diğer verilerinizden çıkardığı 'Gölge Çıkarımlar' ile oluşturulur."
                        </p>
                    </div>
                    <p>
                        Dijital Ayna, suyun altına iner. Pil seviyenizden, ekranı kaydırma hızınıza kadar toplanan her küçük detayın hakkınızda ne anlama geldiğini size gösterir.
                    </p>
                </div>
            </div>

            <div class="iceberg-container p-8 flex flex-col justify-between">
                <div class="iceberg-water-line"></div>
                
                <!-- Above Water -->
                <div class="relative z-20 text-center">
                    <span class="inline-block px-3 py-1 rounded bg-blue-500/20 text-blue-300 text-[10px] font-bold tracking-widest mb-4">GÖRÜNEN VERİ</span>
                    <div class="space-y-2">
                        <div class="text-slate-900 dark:text-white font-medium">Fotoğraflar, Beğeniler, Mesajlar</div>
                        <div class="text-slate-400 dark:text-gray-500 text-sm italic">"Paylaştığım veriler güvende."</div>
                    </div>
                </div>

                <!-- Below Water -->
                <div class="relative z-20 text-center">
                    <div class="space-y-3 mb-4">
                        <div class="text-blue-400/80 font-mono text-sm">Cihaz Parmak İzi</div>
                        <div class="text-purple-400/80 font-mono text-sm">Lokasyon Örüntüsü</div>
                        <div class="text-emerald-400/80 font-mono text-sm">Psikolojik Profilleme</div>
                        <div class="text-red-400/80 font-mono text-sm">Satın Alma Tahmini</div>
                    </div>
                    <span class="inline-block px-3 py-1 rounded bg-blue-900/40 text-blue-400 text-[10px] font-bold tracking-widest">GÖLGE PROFİLLEME</span>
                </div>

                <!-- Background Iceberg Shape (Simplified) -->
                <div class="absolute inset-0 flex justify-center items-center pointer-events-none opacity-20">
                    <svg viewBox="0 0 200 200" class="w-full h-full text-blue-500 fill-current">
                        <path d="M100 20 L160 80 L140 180 L60 180 L40 80 Z" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Modules Section -->
    <section class="max-w-7xl mx-auto px-6 mb-32">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold mb-4" style="font-family: var(--font-heading);">Keşif Araçları</h2>
            <p class="text-slate-500 dark:text-gray-400">Verinizin yolculuğunu 4 farklı boyutta inceleyin.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Feature 1 -->
            <a href="#simulator-section" class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 group hover:border-amber-500/50 hover:bg-amber-500/5 transition-all duration-500 text-left">
                <div class="w-14 h-14 rounded-2xl bg-white dark:bg-[#0f172a] border border-slate-200 dark:border-white/5 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">🍪</div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: var(--font-heading);">Gölge Profil</h3>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Sadece çerezleri kabul ederek sistemin sizin hakkınızda nasıl çıkarımlar yaptığını anlık görün.</p>
                <div class="mt-6 text-amber-400 text-xs font-bold uppercase tracking-widest">Simülasyonu Aç →</div>
            </a>

            <!-- Feature 2 -->
            <a href="{{ route('mirror.index') }}" class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 group hover:border-blue-500/50 hover:bg-blue-500/5 transition-all duration-500">
                <div class="w-14 h-14 rounded-2xl bg-white dark:bg-[#0f172a] border border-slate-200 dark:border-white/5 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">🪞</div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: var(--font-heading);">Dijital Ayna</h3>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Platformların gizlilik sözleşmelerinin altında yatan derin veri noktalarını tüm çıplaklığıyla inceleyin.</p>
                <div class="mt-6 text-blue-400 text-xs font-bold uppercase tracking-widest">Aynaya Bak →</div>
            </a>

            <!-- Feature 3 -->
            <a href="{{ route('versus') }}?a=whatsapp&b=instagram" class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 group hover:border-purple-500/50 hover:bg-purple-500/5 transition-all duration-500">
                <div class="w-14 h-14 rounded-2xl bg-white dark:bg-[#0f172a] border border-slate-200 dark:border-white/5 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">⚔️</div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: var(--font-heading);">Kıyaslama Modu</h3>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">Platformların veri iştahını yan yana getirin. Hangi uygulama mahremiyetinize daha çok saygı duyuyor?</p>
                <div class="mt-6 text-purple-400 text-xs font-bold uppercase tracking-widest">Karşılaştır →</div>
            </a>

            <!-- Feature 4 -->
            <a href="{{ route('vaka.analizi') }}" class="bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl p-8 group hover:border-red-500/50 hover:bg-red-500/5 transition-all duration-500">
                <div class="w-14 h-14 rounded-2xl bg-white dark:bg-[#0f172a] border border-slate-200 dark:border-white/5 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">🔍</div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: var(--font-heading);">Vaka Analizi</h3>
                <p class="text-sm text-slate-500 dark:text-gray-400 leading-relaxed">"Telefonum beni dinliyor" yanılgısının arkasındaki gerçeği akademik kaynaklarla keşfedin.</p>
                <div class="mt-6 text-red-400 text-xs font-bold uppercase tracking-widest">İncele →</div>
            </a>

        </div>
    </section>

    <!-- Simulator Section Integrated -->
    <div id="simulator-section" class="min-h-screen pt-32 pb-20 px-6 flex flex-col items-center justify-center overflow-hidden border-t border-slate-200 dark:border-white/5 relative">
        <!-- Yellow/Amber Glows for Cookie Simulator -->
        <div class="absolute inset-0 z-[-1] pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] rounded-full opacity-10 blur-[150px]" style="background: radial-gradient(circle, #f59e0b 0%, transparent 70%);"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full opacity-10 blur-[150px]" style="background: radial-gradient(circle, #d97706 0%, transparent 70%);"></div>
        </div>
        
        <!-- Header Text -->
        <div class="text-center mb-12 animate-[fade-in_0.8s_ease-out]">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-4" style="font-family: var(--font-heading, 'Space Grotesk');">Çerez Simülasyonu</h2>
            <p class="text-slate-500 dark:text-gray-400 max-w-xl mx-auto">Tek bir "Kabul Et" butonunun arkasında dönen devasa veri ağını keşfedin.</p>
        </div>

        <!-- MacBook Mockup Container -->
        <div class="relative w-full max-w-5xl perspective-1000 group">
            
            <!-- MacBook Body -->
            <div class="relative bg-slate-200 dark:bg-[#2d2d30] rounded-t-[30px] p-4 border-t border-x border-slate-300 dark:border-white/10 shadow-2xl overflow-hidden transition-transform duration-700">
                
                <!-- Screen Bezel -->
                <div class="bg-slate-50 dark:bg-[#0a0a0c] rounded-[18px] p-1.5 md:p-3 relative overflow-hidden aspect-[16/10] border border-slate-200 dark:border-white/5">
                    
                    <!-- Webcam -->
                    <div class="absolute top-2 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-50">
                        <div class="w-1.5 h-1.5 rounded-full bg-amber-500/20"></div>
                        <div class="w-2 h-2 rounded-full bg-black border border-slate-300 dark:border-white/10"></div>
                    </div>

                    <!-- Browser Window Mockup -->
                    <div class="w-full h-full bg-slate-50 dark:bg-[#080810] rounded-[10px] overflow-hidden flex flex-col relative" x-data="simulatorCore()">
                        
                        <!-- Browser Header -->
                        <div class="bg-slate-100 dark:bg-[#1a1a1e] px-4 py-2 flex items-center gap-4 border-b border-slate-200 dark:border-white/5">
                            <div class="flex gap-1.5">
                                <div class="w-2.5 h-2.5 rounded-full bg-red-500/50"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-500/50"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500/50"></div>
                            </div>
                            <div class="flex-1 bg-slate-50 dark:bg-[#080810] rounded-md py-1 px-3 text-[10px] text-slate-400 dark:text-gray-500 font-mono flex items-center justify-between">
                                <span>dijitalayna.com/cerez-simulasyonu</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </div>
                        </div>

                        <!-- Browser Content (The Simulation Site) -->
                        <div class="flex-1 relative overflow-hidden bg-gradient-to-br from-[#1a140a] to-[#050505]">
                            
                            <!-- Fake Page Content (Blurred/Faded) -->
                            <div class="p-8 space-y-6 opacity-30 pointer-events-none filter blur-[2px]">
                                <div class="h-8 w-1/3 bg-white/10 rounded"></div>
                                <div class="h-4 w-full bg-slate-100 dark:bg-white/5 rounded"></div>
                                <div class="h-4 w-5/6 bg-slate-100 dark:bg-white/5 rounded"></div>
                                <div class="grid grid-cols-3 gap-4 mt-8">
                                    <div class="aspect-video bg-slate-100 dark:bg-white/5 rounded-xl border border-slate-200 dark:border-white/5"></div>
                                    <div class="aspect-video bg-slate-100 dark:bg-white/5 rounded-xl border border-slate-200 dark:border-white/5"></div>
                                    <div class="aspect-video bg-slate-100 dark:bg-white/5 rounded-xl border border-slate-200 dark:border-white/5"></div>
                                </div>
                            </div>

                            <!-- The Core Simulation Interaction -->
                            <div class="absolute inset-0 z-40 flex items-center justify-center p-4">
                                
                                <!-- Banner UI -->
                                <div x-show="!isLoading" 
                                     x-transition:enter="transition ease-out duration-500"
                                     x-transition:enter-start="opacity-0 translate-y-12"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     class="max-w-md w-full bg-white/95 dark:bg-[#11111a]/95 backdrop-blur-xl border border-amber-500/30 rounded-3xl p-6 md:p-8 shadow-[0_30px_100px_rgba(0,0,0,0.8)] border-t-amber-500/50">
                                    
                                    <div class="flex items-center gap-4 mb-6">
                                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-3xl shadow-inner">🍪</div>
                                        <div>
                                            <h3 class="text-xl font-bold text-slate-900 dark:text-white leading-tight">Çerez Ayarları</h3>
                                            <p class="text-[10px] text-slate-400 dark:text-gray-500 uppercase tracking-widest font-bold">Gizlilik Protokolü v2.4</p>
                                        </div>
                                    </div>

                                    <p class="text-sm text-slate-500 dark:text-gray-400 mb-8 leading-relaxed">
                                        Sitemiz, size en iyi deneyimi sunmak, trafiği analiz etmek ve reklamları kişiselleştirmek için çerezleri kullanır. "Kabul Et" butonuna basarak tüm veri toplama süreçlerine onay vermiş olursunuz.
                                    </p>

                                    <div class="flex flex-col gap-3">
                                        <button @click="startScanning()" class="w-full py-4 rounded-xl text-slate-900 dark:text-white font-bold text-lg transition-all shadow-[0_0_25px_rgba(245,158,11,0.4)] hover:shadow-[0_0_40px_rgba(245,158,11,0.6)] hover:-translate-y-1 bg-gradient-to-r from-amber-500 to-orange-600">
                                            Kabul Et ve Keşfet
                                        </button>
                                        <button class="text-xs text-gray-600 hover:text-slate-500 dark:text-gray-400 transition-colors py-2 font-medium">Ayarları Özelleştir (Kısıtlı Erişim)</button>
                                    </div>
                                </div>

                                <!-- Loading / Scanning UI -->
                                <div x-show="isLoading" 
                                     x-transition:enter="transition ease-out duration-500"
                                     x-transition:enter-start="opacity-0 scale-90"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     class="text-center space-y-8 max-w-sm w-full">
                                    
                                    <div class="relative w-32 h-32 mx-auto">
                                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                            <circle class="text-slate-900 dark:text-white/5" stroke-width="6" stroke="currentColor" fill="none" r="42" cx="50" cy="50" />
                                            <circle class="text-amber-500 transition-all duration-300" stroke-width="6" stroke-dasharray="264" :stroke-dashoffset="264 - (264 * progress / 100)" stroke-linecap="round" stroke="currentColor" fill="none" r="42" cx="50" cy="50" />
                                        </svg>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <span class="text-2xl font-bold text-slate-900 dark:text-white font-mono" x-text="`${progress}%`"></span>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        <h4 class="text-slate-900 dark:text-white font-bold text-xl tracking-tight" x-text="currentStatus"></h4>
                                        <div class="flex justify-center gap-1" x-show="!isFinished">
                                            <template x-for="i in 3">
                                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse" :style="`animation-delay: ${i*0.2}s`"></div>
                                            </template>
                                        </div>
                                        
                                        <div x-show="isFinished" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" class="pt-4 relative z-50">
                                            <a href="{{ route('persona.show') }}" class="block w-full py-3 rounded-xl text-slate-900 dark:text-white font-bold text-lg transition-all shadow-[0_0_25px_rgba(16,185,129,0.4)] hover:shadow-[0_0_40px_rgba(16,185,129,0.6)] hover:-translate-y-1 bg-gradient-to-r from-emerald-500 to-teal-600 relative z-50 cursor-pointer pointer-events-auto">
                                                Sonuçları Gör
                                            </a>
                                        </div>
                                    </div>

                                    <div class="bg-black/40 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-2xl p-4 text-left font-mono text-[10px] space-y-1 h-32 overflow-hidden relative">
                                        <div class="absolute inset-x-0 top-0 h-8 bg-gradient-to-b from-black/60 to-transparent pointer-events-none z-10"></div>
                                        <div class="space-y-1">
                                            <template x-for="log in logs">
                                                <div class="text-slate-400 dark:text-gray-500 transition-opacity duration-300" :class="log.active ? 'text-amber-400' : 'opacity-40'">
                                                    <span class="text-amber-600 mr-2">></span> <span x-text="log.text"></span>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="absolute inset-x-0 bottom-0 h-8 bg-gradient-to-t from-black/60 to-transparent pointer-events-none z-10"></div>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>
                
                <!-- MacBook Base / Hinge -->
                <div class="h-3 md:h-5 w-[104%] -ml-[2%] bg-slate-300 dark:bg-[#1c1c1e] rounded-b-[20px] shadow-2xl relative z-10"></div>
                <div class="h-1.5 md:h-2 w-1/4 mx-auto bg-slate-400 dark:bg-[#101012] rounded-b-xl"></div>

            </div>
        </div>

        <!-- Footer Text -->
        <div class="mt-16 text-center text-gray-600 text-xs font-mono max-w-lg mx-auto leading-relaxed">
            [DİKKAT]: Bu sayfa bir siber farkındalık aracıdır. "Kabul Et" butonuna basıldığında cihazınızdan alınan değişkenler simüle edilerek profil çıkarımı yapılır. Gerçek verileriniz sunucularımızda saklanmaz.
        </div>
    </div>

    <script>
        function simulatorCore() {
            return {
                isLoading: false,
                isFinished: false,
                progress: 0,
                currentStatus: 'Hazırlanıyor...',
                logs: [],
                allLogs: [
                    'Bağlantı protokolü başlatıldı',
                    'Cihaz kimliği (Fingerprint) taranıyor',
                    'Ekran çözünürlüğü ve GPU verisi alındı',
                    'IP üzerinden konum verisi çözümlendi',
                    'İşletim sistemi ve sürüm tespit edildi',
                    'Saat dilimi ve dil tercihleri işlendi',
                    'Donanım yetenekleri analiz edildi',
                    'Sosyal grafik çıkarımı yapılıyor',
                    'Reklam kimliği (IDFA) simüle ediliyor',
                    'Psikolojik profil haritalanıyor',
                    'Veri paketi şifrelendi ve gönderildi'
                ],

                startScanning() {
                    this.isLoading = true;
                    this.progress = 0;
                    this.currentStatus = 'Analiz Başlatıldı';
                    
                    let logIndex = 0;
                    const interval = setInterval(() => {
                        this.progress += Math.floor(Math.random() * 5) + 2;
                        
                        if (this.progress % 10 === 0 && logIndex < this.allLogs.length) {
                            this.logs.unshift({ text: this.allLogs[logIndex], active: true });
                            if (this.logs.length > 6) this.logs.pop();
                            this.currentStatus = this.allLogs[logIndex];
                            logIndex++;
                        }

                        if (this.progress >= 100) {
                            this.progress = 100;
                            clearInterval(interval);
                            this.finalize();
                        }
                    }, 100);
                },

                async finalize() {
                    const payload = {
                        user_agent: navigator.userAgent,
                        device_type: /Mobi|Android/i.test(navigator.userAgent) ? 'Mobil Cihaz' : 'Masaüstü',
                        os: navigator.platform,
                        browser: navigator.userAgent.includes("Chrome") ? "Chrome" : (navigator.userAgent.includes("Firefox") ? "Firefox" : "Diğer"),
                        screen_resolution: `${window.screen.width}x${window.screen.height}`,
                        language: navigator.language,
                        timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
                        referrer: document.referrer || 'Doğrudan (Direct)'
                    };

                    try {
                        const response = await fetch('/api/consent', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                consent_type: 'all',
                                payload: payload
                            })
                        });
                        
                        if(response.ok) {
                            this.isFinished = true;
                            this.currentStatus = 'Analiz Tamamlandı';
                        }
                    } catch (e) {
                        console.error(e);
                        this.isFinished = true;
                        this.currentStatus = 'Analiz Tamamlandı';
                    }
                }
            }
        }
    </script>

    <style>
        .perspective-1000 {
            perspective: 1000px;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-public-layout>
