<x-public-layout>
    <style>
        .case-gradient { background: linear-gradient(135deg, #0f172a 0%, #1e1b2e 50%, #0f172a 100%); }
        .bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; }
        .platform-tag { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
        .step-line { position: absolute; left: 24px; top: 60px; bottom: 0; width: 2px; background: linear-gradient(180deg, rgba(255,255,255,0.1) 0%, transparent 100%); }
        .step-dot { width: 12px; height: 12px; border-radius: 50%; position: absolute; left: 19px; top: 20px; z-index: 10; }
        .step-dot-ring { width: 20px; height: 20px; border-radius: 50%; position: absolute; left: 15px; top: 16px; z-index: 5; opacity: 0.3; }
        .source-link { color: #60a5fa; text-decoration: underline; text-underline-offset: 2px; }
        .source-link:hover { color: #93c5fd; }
        .verdict-glow { box-shadow: 0 0 80px rgba(16, 185, 129, 0.15), 0 0 160px rgba(16, 185, 129, 0.05); }
        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-up { animation: fadeSlideUp 0.6s ease-out forwards; }
        @keyframes pulseGlow { 0%, 100% { box-shadow: 0 0 20px rgba(239, 68, 68, 0.3); } 50% { box-shadow: 0 0 40px rgba(239, 68, 68, 0.6); } }
        .pulse-alert { animation: pulseGlow 2s ease-in-out infinite; }
    </style>

    <!-- Background -->
    <div class="fixed inset-0 z-[-1] pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[150px]" style="background: radial-gradient(circle, #6366f1 0%, transparent 70%);"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full opacity-10 blur-[120px]" style="background: radial-gradient(circle, #ef4444 0%, transparent 70%);"></div>
    </div>

    <div class="min-h-screen pt-32 pb-20 px-6 max-w-5xl mx-auto" x-data="vakaAnalizi()">

        <!-- Hero -->
        <div class="text-center mb-20">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-red-500/20 bg-red-500/5 text-red-400 text-xs font-bold tracking-widest uppercase mb-8">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                Vaka Analizi
            </div>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white mb-6 tracking-tight leading-[1.1]" style="font-family: var(--font-heading, 'Space Grotesk');">
                "Telefonum Beni<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-orange-400">Dinliyor mu?</span>"
            </h1>
            <p class="text-lg text-slate-500 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                Gerçek platform politikalarına ve akademik araştırmalara dayanan bir farkındalık senaryosu. Her adımdaki kaynaklar doğrulanabilir gerçeklerdir.
            </p>
        </div>

        <!-- THE INCIDENT -->
        <section class="mb-16">
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] p-8 md:p-10 relative overflow-hidden">
                <!-- Red accent top -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-500 via-orange-500 to-red-500"></div>

                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Left: Story -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center text-lg">📋</div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">Olay</h2>
                                <p class="text-[10px] text-slate-400 dark:text-gray-500 uppercase tracking-widest font-bold">Dosya No: DM-2024-0847</p>
                            </div>
                        </div>

                        <div class="space-y-4 text-slate-600 dark:text-gray-300 leading-relaxed">
                            <p>
                                <strong class="text-slate-900 dark:text-white">Ahmet (24)</strong>, bilgisayar mühendisliği son sınıf öğrencisi. Telefonunda <strong class="text-slate-900 dark:text-white">Instagram, WhatsApp, YouTube, Google Maps</strong> ve <strong class="text-slate-900 dark:text-white">Spotify</strong> yüklü.
                            </p>
                            <p>
                                Bir cumartesi öğleden sonra, arkadaşı <strong class="text-slate-900 dark:text-white">Elif</strong> ile bir kafede oturuyorlar. Ahmet sohbet sırasında <em>"Koşuya başlamak istiyorum, iyi bir koşu ayakkabısı bakıyorum"</em> diyor.
                            </p>
                            <div class="bg-red-500/5 border-l-4 border-red-500 p-5 rounded-r-xl my-6 pulse-alert">
                                <p class="text-slate-900 dark:text-white font-semibold text-base">
                                    ⚠️ 45 dakika sonra Instagram'ı açtığında karşısına <span class="text-red-400">Nike ZoomX koşu ayakkabısı</span> reklamı çıkıyor.
                                </p>
                                <p class="text-slate-500 dark:text-gray-400 text-sm mt-2 italic">
                                    "Telefonum beni dinliyor, başka açıklaması yok!" — Ahmet
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Platform badges -->
                    <div class="md:w-64 flex-shrink-0">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-2xl border border-slate-200 dark:border-white/5 p-6">
                            <p class="text-[10px] text-slate-400 dark:text-gray-500 uppercase tracking-widest font-bold mb-4">Ahmet'in Uygulamaları</p>
                            <div class="space-y-3">
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ asset('images/logos/instagram.png') }}" alt="Instagram" class="w-8 h-8 rounded-lg object-contain">
                                    <span class="text-slate-600 dark:text-gray-300">Instagram</span>
                                    <span class="ml-auto text-[10px] text-gray-600">Meta</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ asset('images/logos/whatsapp.png') }}" alt="WhatsApp" class="w-8 h-8 rounded-lg object-contain">
                                    <span class="text-slate-600 dark:text-gray-300">WhatsApp</span>
                                    <span class="ml-auto text-[10px] text-gray-600">Meta</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ asset('images/logos/youtube.png') }}" alt="YouTube" class="w-8 h-8 rounded-lg object-contain">
                                    <span class="text-slate-600 dark:text-gray-300">YouTube</span>
                                    <span class="ml-auto text-[10px] text-gray-600">Google</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ asset('images/logos/google-maps.png') }}" alt="Google Maps" class="w-8 h-8 rounded-lg object-contain">
                                    <span class="text-slate-600 dark:text-gray-300">Google Maps</span>
                                    <span class="ml-auto text-[10px] text-gray-600">Google</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ asset('images/logos/spotify.png') }}" alt="Spotify" class="w-8 h-8 rounded-lg object-contain">
                                    <span class="text-slate-600 dark:text-gray-300">Spotify</span>
                                    <span class="ml-auto text-[10px] text-gray-600">Spotify AB</span>
                                </div>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-200 dark:border-white/5">
                                <p class="text-[10px] text-slate-400 dark:text-gray-500 uppercase tracking-widest font-bold mb-2">Sahip Şirketler</p>
                                <div class="flex gap-2 flex-wrap">
                                    <span class="platform-tag bg-blue-500/10 text-blue-400 border border-blue-500/20">Meta (2 uygulama)</span>
                                    <span class="platform-tag bg-red-500/10 text-red-400 border border-red-500/20">Google (2 uygulama)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- INVESTIGATION HEADER -->
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white mb-3" style="font-family: var(--font-heading, 'Space Grotesk');">
                🔍 Soruşturma: Gerçekte Ne Oldu?
            </h2>
            <p class="text-slate-500 dark:text-gray-400 max-w-lg mx-auto text-sm">
                Tüm bilgiler platformların resmi gizlilik politikalarından ve akademik kaynaklardan alınmıştır. Detayları görmek için her adıma tıklayın.
            </p>
        </div>

        <!-- EVIDENCE STEPS -->
        <section class="space-y-6 mb-16">

            <!-- Step 1: YouTube -->
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] overflow-hidden transition-all duration-500">
                <button @click="toggleStep(0)" class="w-full p-6 md:p-8 flex items-start gap-5 text-left cursor-pointer hover:bg-slate-100 dark:bg-white/[0.02] transition-colors">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-[#FF0000]/10 border border-[#FF0000]/20 flex items-center justify-center text-xl font-bold text-[#FF0000]">1</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">YouTube İzleme Geçmişi</h3>
                            <span class="platform-tag bg-[#FF0000]/10 text-[#FF0000] border border-[#FF0000]/20">Google</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 font-mono">5 gün önce</span>
                        </div>
                        <p class="text-slate-500 dark:text-gray-400 text-sm mt-2">Ahmet'in YouTube izleme geçmişi Google Ads profilini nasıl şekillendirdi?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-gray-500 flex-shrink-0 mt-1 transition-transform" :class="openSteps.includes(0) && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="openSteps.includes(0)" x-collapse class="border-t border-slate-200 dark:border-white/5">
                    <div class="p-6 md:p-8 md:pl-[88px] space-y-4">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-5 border border-slate-200 dark:border-white/5">
                            <p class="text-[10px] text-[#FF0000] uppercase tracking-widest font-bold mb-3">📎 Tespit Edilen Veri</p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm">
                                Ahmet, 5 gün önce YouTube'da <strong class="text-slate-900 dark:text-white">"Başlangıç seviyesi 5K koşu programı"</strong> ve <strong class="text-slate-900 dark:text-white">"Koşu ayakkabısı nasıl seçilir?"</strong> videolarını izlemiştir. YouTube izleme geçmişi, Google hesabıyla eşleştirilir.
                            </p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm mt-3">
                                Google Ads sistemi bu aktiviteyi analiz ederek Ahmet'i <strong class="text-amber-400">"Spor & Fitness"</strong> ve <strong class="text-amber-400">"Koşu Ekipmanları"</strong> reklam ilgi alanı segmentlerine eklemiştir. Ahmet bunu <a href="https://adssettings.google.com" target="_blank" class="source-link">adssettings.google.com</a> adresinden bizzat görebilir.
                            </p>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-400 dark:text-gray-500">
                            <span class="text-blue-400 mt-0.5">📖</span>
                            <span><strong class="text-slate-500 dark:text-gray-400">Kaynak:</strong> Google Gizlilik Politikası — <em>"Hizmetlerimizi kullanırken oluşturduğunuz veya bize sağladığınız bilgileri, kişiselleştirilmiş reklamlar dahil olmak üzere kullanırız."</em> — <a href="https://policies.google.com/privacy" target="_blank" class="source-link">policies.google.com/privacy</a></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Spotify -->
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] overflow-hidden transition-all duration-500">
                <button @click="toggleStep(1)" class="w-full p-6 md:p-8 flex items-start gap-5 text-left cursor-pointer hover:bg-slate-100 dark:bg-white/[0.02] transition-colors">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-[#1DB954]/10 border border-[#1DB954]/20 flex items-center justify-center text-xl font-bold text-[#1DB954]">2</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">Spotify Dinleme Alışkanlığı</h3>
                            <span class="platform-tag bg-[#1DB954]/10 text-[#1DB954] border border-[#1DB954]/20">Spotify AB</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 font-mono">Son 2 hafta</span>
                        </div>
                        <p class="text-slate-500 dark:text-gray-400 text-sm mt-2">Müzik zevki bile bir veri noktasıdır. Spotify bunu nasıl kullandı?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-gray-500 flex-shrink-0 mt-1 transition-transform" :class="openSteps.includes(1) && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="openSteps.includes(1)" x-collapse class="border-t border-slate-200 dark:border-white/5">
                    <div class="p-6 md:p-8 md:pl-[88px] space-y-4">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-5 border border-slate-200 dark:border-white/5">
                            <p class="text-[10px] text-[#1DB954] uppercase tracking-widest font-bold mb-3">📎 Tespit Edilen Veri</p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm">
                                Ahmet son 2 haftada Spotify'da <strong class="text-slate-900 dark:text-white">"Workout Hits 2024"</strong>, <strong class="text-slate-900 dark:text-white">"Koşu Motivasyon"</strong> ve <strong class="text-slate-900 dark:text-white">"Running Beats"</strong> çalma listelerini sık sık dinlemiştir.
                            </p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm mt-3">
                                Spotify'ın gizlilik politikasına göre, dinleme verileri reklam ortaklarıyla paylaşılabilir. Ahmet'in profili artık <strong class="text-amber-400">"Aktif yaşam tarzı"</strong> ve <strong class="text-amber-400">"Fitness meraklısı"</strong> etiketleriyle işaretlenmiştir. Bu segmentasyon verileri, üçüncü taraf reklam ağlarına (ör. Google Ads, Meta Audience Network) aktarılır.
                            </p>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-400 dark:text-gray-500">
                            <span class="text-blue-400 mt-0.5">📖</span>
                            <span><strong class="text-slate-500 dark:text-gray-400">Kaynak:</strong> Spotify Gizlilik Politikası — <em>"Kişiselleştirilmiş reklamlar sunmak için verilerinizi reklam ortaklarımızla paylaşabiliriz."</em> — <a href="https://www.spotify.com/legal/privacy-policy/" target="_blank" class="source-link">spotify.com/legal/privacy-policy</a></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Google Maps -->
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] overflow-hidden transition-all duration-500">
                <button @click="toggleStep(2)" class="w-full p-6 md:p-8 flex items-start gap-5 text-left cursor-pointer hover:bg-slate-100 dark:bg-white/[0.02] transition-colors">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-[#4285F4]/10 border border-[#4285F4]/20 flex items-center justify-center text-xl font-bold text-[#4285F4]">3</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">Google Maps Konum Geçmişi</h3>
                            <span class="platform-tag bg-[#4285F4]/10 text-[#4285F4] border border-[#4285F4]/20">Google</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 font-mono">Geçen hafta sonu</span>
                        </div>
                        <p class="text-slate-500 dark:text-gray-400 text-sm mt-2">Fiziksel konumunuz bile reklamcılar için bir sinyal. Ahmet farkında bile değildi.</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-gray-500 flex-shrink-0 mt-1 transition-transform" :class="openSteps.includes(2) && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="openSteps.includes(2)" x-collapse class="border-t border-slate-200 dark:border-white/5">
                    <div class="p-6 md:p-8 md:pl-[88px] space-y-4">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-5 border border-slate-200 dark:border-white/5">
                            <p class="text-[10px] text-[#4285F4] uppercase tracking-widest font-bold mb-3">📎 Tespit Edilen Veri</p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm">
                                Geçen hafta sonu Ahmet bir AVM'yi ziyaret etmiştir. Google Maps konum geçmişi, Ahmet'in <strong class="text-slate-900 dark:text-white">Decathlon</strong> ve <strong class="text-slate-900 dark:text-white">Nike Store</strong> mağazalarının yakınında yaklaşık <strong class="text-slate-900 dark:text-white">12 dakika</strong> geçirdiğini kaydetmiştir.
                            </p>
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed text-sm mt-3">
                                Google Ads, reklamverenlere <strong class="text-amber-400">"Store Visits"</strong> (Mağaza Ziyareti) adlı bir metrik sunar. Bu sistem, konum geçmişi verilerini kullanarak bir kullanıcının belirli bir mağaza türünün yakınında bulunup bulunmadığını analiz eder. Ahmet artık <strong class="text-amber-400">"Spor perakende mağazası ziyaretçisi"</strong> olarak etiketlenmiştir.
                            </p>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-400 dark:text-gray-500">
                            <span class="text-blue-400 mt-0.5">📖</span>
                            <span><strong class="text-slate-500 dark:text-gray-400">Kaynak:</strong> Google Ads Yardım Merkezi — <em>"Mağaza ziyareti dönüşümleri, konum geçmişini etkinleştirmiş kullanıcıların anonim ve toplu verilerini kullanır."</em> — <a href="https://support.google.com/google-ads/answer/6100636" target="_blank" class="source-link">Google Ads Store Visits</a></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Meta / Social Graph -->
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] overflow-hidden transition-all duration-500">
                <button @click="toggleStep(3)" class="w-full p-6 md:p-8 flex items-start gap-5 text-left cursor-pointer hover:bg-slate-100 dark:bg-white/[0.02] transition-colors">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-[#a855f7]/10 border border-[#a855f7]/20 flex items-center justify-center text-xl font-bold text-[#a855f7]">4</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">Sosyal Çevre Analizi — "Elif Faktörü"</h3>
                            <span class="platform-tag bg-[#a855f7]/10 text-[#a855f7] border border-[#a855f7]/20">Meta</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 font-mono">Süregelen</span>
                        </div>
                        <p class="text-slate-500 dark:text-gray-400 text-sm mt-2">En kritik kanıt: Ahmet'in arkadaşı Elif, farkında olmadan Ahmet'in reklam profilini şekillendirdi.</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-gray-500 flex-shrink-0 mt-1 transition-transform" :class="openSteps.includes(3) && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="openSteps.includes(3)" x-collapse class="border-t border-slate-200 dark:border-white/5">
                    <div class="p-6 md:p-8 md:pl-[88px] space-y-4">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-5 border border-slate-200 dark:border-white/5">
                            <p class="text-[10px] text-[#a855f7] uppercase tracking-widest font-bold mb-3">📎 Tespit Edilen Veri</p>
                            <div class="space-y-3 text-slate-600 dark:text-gray-300 leading-relaxed text-sm">
                                <p>
                                    <strong class="text-slate-900 dark:text-white">Elif</strong>, Instagram'da <strong class="text-slate-900 dark:text-white">@nike</strong>, <strong class="text-slate-900 dark:text-white">@adidasrunning</strong> ve <strong class="text-slate-900 dark:text-white">@raborunning</strong> sayfalarını takip etmektedir. Geçen hafta Nike'ın resmi web sitesini ziyaret etmiştir — bu ziyaret, sitedeki <strong class="text-amber-400">Meta Pixel</strong> (eski adıyla Facebook Pixel) tarafından kaydedilmiştir.
                                </p>
                                <p>
                                    Meta, Ahmet ve Elif'in sık sık aynı konumda bulunduğunu bilmektedir (Instagram konum verisi ve WhatsApp iletişim sıklığı). Meta'nın <strong class="text-amber-400">"Lookalike Audiences"</strong> (Benzer Hedef Kitle) özelliği, Elif'e gösterilen reklamları, Elif ile benzer profildeki kişilere — yani Ahmet'e — de göstermektedir.
                                </p>
                                <p>
                                    Ayrıca 2017'de Graz Teknik Üniversitesi'nden araştırmacı David Garcia'nın <em>Science Advances</em> dergisinde yayımlanan çalışması, Facebook'un kullanıcıların <strong class="text-amber-400">rehber listesini yüklemesiyle</strong> dahi bir hesabı olmayan kişiler hakkında "gölge profil" oluşturabildiğini belgelemiştir.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-400 dark:text-gray-500">
                            <span class="text-blue-400 mt-0.5">📖</span>
                            <span><strong class="text-slate-500 dark:text-gray-400">Kaynaklar:</strong> (1) Meta Veri Politikası — <a href="https://www.facebook.com/privacy/policy/" target="_blank" class="source-link">facebook.com/privacy/policy</a> &nbsp;|&nbsp; (2) Garcia, D. (2017). "Leaking Privacy and Shadow Profiles in Online Social Networks." <em>Science Advances</em>, 3(8). — <a href="https://doi.org/10.1126/sciadv.1701172" target="_blank" class="source-link">DOI: 10.1126/sciadv.1701172</a></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 5: Confirmation Bias -->
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] overflow-hidden transition-all duration-500">
                <button @click="toggleStep(4)" class="w-full p-6 md:p-8 flex items-start gap-5 text-left cursor-pointer hover:bg-slate-100 dark:bg-white/[0.02] transition-colors">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-xl font-bold text-amber-500">5</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 flex-wrap">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white" style="font-family: var(--font-heading, 'Space Grotesk');">Onay Yanlılığı (Confirmation Bias)</h3>
                            <span class="platform-tag bg-amber-500/10 text-amber-500 border border-amber-500/20">Psikoloji</span>
                            <span class="text-xs text-slate-400 dark:text-gray-500 font-mono">Bilişsel Faktör</span>
                        </div>
                        <p class="text-slate-500 dark:text-gray-400 text-sm mt-2">İnsan beyni neden "dinlendiğine" inanmak istiyor? Cevap psikolojide.</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-gray-500 flex-shrink-0 mt-1 transition-transform" :class="openSteps.includes(4) && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="openSteps.includes(4)" x-collapse class="border-t border-slate-200 dark:border-white/5">
                    <div class="p-6 md:p-8 md:pl-[88px] space-y-4">
                        <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-5 border border-slate-200 dark:border-white/5">
                            <p class="text-[10px] text-amber-500 uppercase tracking-widest font-bold mb-3">📎 Psikolojik Analiz</p>
                            <div class="space-y-3 text-slate-600 dark:text-gray-300 leading-relaxed text-sm">
                                <p>
                                    Pazarlama araştırma şirketi Yankelovich'in raporuna göre, ortalama bir şehir sakini günde yaklaşık <strong class="text-slate-900 dark:text-white">4.000 ila 10.000</strong> reklam mesajına maruz kalmaktadır (dijital, fiziksel, sesli tüm kanallar dahil).
                                </p>
                                <p>
                                    Ahmet o gün Instagram, YouTube ve web tarayıcısında tahminen <strong class="text-slate-900 dark:text-white">yüzlerce reklam</strong> gördü. Ancak bunların sadece <strong class="text-amber-400">bir tanesi</strong> — Nike koşu ayakkabısı — kafedeki sohbetiyle örtüştü. Beyin bu tek eşleşmeyi fark edip diğer yüzlerce alakasız reklamı görmezden geldi.
                                </p>
                                <p>
                                    Bu durum, bilişsel psikolojide <strong class="text-amber-400">"Onay Yanlılığı" (Confirmation Bias)</strong> olarak adlandırılır: İnsanlar, önceden var olan inançlarını doğrulayan kanıtları fark etme ve hatırlama eğilimindedir. "Telefonum beni dinliyor" inancı, bu yanlılığın en yaygın dijital çağ tezahürlerinden biridir.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2 text-xs text-slate-400 dark:text-gray-500">
                            <span class="text-blue-400 mt-0.5">📖</span>
                            <span><strong class="text-slate-500 dark:text-gray-400">Kaynaklar:</strong> (1) Wason, P. C. (1960). "On the failure to eliminate hypotheses in a conceptual task." <em>Quarterly Journal of Experimental Psychology</em>, 12(3), 129-140. &nbsp;|&nbsp; (2) Yankelovich Consumer Research — "Marketing Receptivity" Raporu.</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- VERDICT -->
        <section class="mb-16">
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] verdict-glow p-8 md:p-12 relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-500"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/5 rounded-full blur-[80px] pointer-events-none"></div>

                <div class="text-center relative z-10">
                    <div class="text-4xl mb-6">⚖️</div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white mb-6" style="font-family: var(--font-heading, 'Space Grotesk');">
                        Sonuç
                    </h2>

                    <!-- Data Flow Diagram -->
                    <div class="max-w-2xl mx-auto mb-10">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                            <div class="bg-[#FF0000]/5 border border-[#FF0000]/20 rounded-xl p-3 text-center">
                                <div class="text-xs font-bold text-[#FF0000] mb-1">YouTube</div>
                                <div class="text-[10px] text-slate-500 dark:text-gray-400">İlgi Alanı</div>
                            </div>
                            <div class="bg-[#1DB954]/5 border border-[#1DB954]/20 rounded-xl p-3 text-center">
                                <div class="text-xs font-bold text-[#1DB954] mb-1">Spotify</div>
                                <div class="text-[10px] text-slate-500 dark:text-gray-400">Yaşam Tarzı</div>
                            </div>
                            <div class="bg-[#4285F4]/5 border border-[#4285F4]/20 rounded-xl p-3 text-center">
                                <div class="text-xs font-bold text-[#4285F4] mb-1">Google Maps</div>
                                <div class="text-[10px] text-slate-500 dark:text-gray-400">Fiziksel Konum</div>
                            </div>
                            <div class="bg-[#a855f7]/5 border border-[#a855f7]/20 rounded-xl p-3 text-center">
                                <div class="text-xs font-bold text-[#a855f7] mb-1">Meta</div>
                                <div class="text-[10px] text-slate-500 dark:text-gray-400">Sosyal Çevre</div>
                            </div>
                        </div>
                        <div class="flex justify-center mb-6">
                            <svg class="w-6 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 40"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v28m0 0l-6-6m6 6l6-6"></path></svg>
                        </div>
                        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-6 text-center">
                            <div class="text-emerald-400 font-bold text-lg" style="font-family: var(--font-heading, 'Space Grotesk');">"Koşu Ayakkabısı Alıcısı"</div>
                            <div class="text-slate-500 dark:text-gray-400 text-sm mt-1">Reklam profili etiketlenme skoru: %94</div>
                        </div>
                    </div>

                    <div class="max-w-2xl mx-auto space-y-5">
                        <p class="text-xl text-slate-900 dark:text-white font-semibold leading-relaxed">
                            Kimse Ahmet'in telefonunu dinlemedi.
                        </p>
                        <p class="text-slate-500 dark:text-gray-400 leading-relaxed">
                            Ancak 4 farklı platformdan gelen veriler — izleme geçmişi, dinleme alışkanlığı, fiziksel konum ve sosyal çevre — birleştiğinde, reklam algoritması Ahmet'in ne isteyeceğini <strong class="text-slate-900 dark:text-white">Ahmet'ten önce</strong> bildi. Kafedeki konuşma sadece bir tesadüftü; reklam zaten o gün gösterilecekti.
                        </p>
                        <p class="text-slate-500 dark:text-gray-400 leading-relaxed">
                            Gerçek şu ki, <strong class="text-emerald-400">dinlemeye ihtiyaçları yok</strong>. Çünkü verileriniz, sizin hakkınızda bir konuşmanın verebileceğinden çok daha fazlasını anlatıyor.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ACADEMIC SOURCES -->
        <section class="mb-16">
            <div class="bg-white dark:bg-slate-900/60 border-slate-200 dark:border-white/5 shadow-lg backdrop-blur-xl rounded-[20px] p-8">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3" style="font-family: var(--font-heading, 'Space Grotesk');">
                    <span class="text-xl">📚</span> Akademik Kaynaklar ve Referanslar
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-blue-400 mb-2">Google Gizlilik Politikası</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">YouTube izleme geçmişi ve konum verisinin reklam hedeflemede kullanımı.</p>
                        <a href="https://policies.google.com/privacy" target="_blank" class="text-xs source-link mt-2 inline-block">policies.google.com/privacy ↗</a>
                    </div>
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-purple-400 mb-2">Meta Veri Politikası</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">Çapraz platform veri paylaşımı (Facebook, Instagram, WhatsApp) ve Lookalike Audiences.</p>
                        <a href="https://www.facebook.com/privacy/policy/" target="_blank" class="text-xs source-link mt-2 inline-block">facebook.com/privacy/policy ↗</a>
                    </div>
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-green-400 mb-2">Garcia, D. (2017)</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">"Leaking Privacy and Shadow Profiles in Online Social Networks." <em>Science Advances</em>, 3(8), e1701172.</p>
                        <a href="https://doi.org/10.1126/sciadv.1701172" target="_blank" class="text-xs source-link mt-2 inline-block">DOI: 10.1126/sciadv.1701172 ↗</a>
                    </div>
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-amber-400 mb-2">Wason, P. C. (1960)</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">"On the failure to eliminate hypotheses in a conceptual task." <em>Quarterly Journal of Experimental Psychology</em>, 12(3).</p>
                        <a href="https://doi.org/10.1080/17470216008416717" target="_blank" class="text-xs source-link mt-2 inline-block">DOI: 10.1080/17470216008416717 ↗</a>
                    </div>
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-emerald-400 mb-2">Spotify Gizlilik Politikası</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">Dinleme verilerinin reklam ortaklarıyla paylaşım koşulları.</p>
                        <a href="https://www.spotify.com/legal/privacy-policy/" target="_blank" class="text-xs source-link mt-2 inline-block">spotify.com/legal/privacy-policy ↗</a>
                    </div>
                    <div class="bg-slate-50 dark:bg-[#080810] rounded-xl p-4 border border-slate-200 dark:border-white/5">
                        <p class="text-xs font-bold text-red-400 mb-2">Google Ads — Store Visits</p>
                        <p class="text-xs text-slate-400 dark:text-gray-500 leading-relaxed">Konum geçmişinden mağaza ziyareti dönüşüm metriği hesaplama yöntemi.</p>
                        <a href="https://support.google.com/google-ads/answer/6100636" target="_blank" class="text-xs source-link mt-2 inline-block">Google Ads Yardım Merkezi ↗</a>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <script>
        function vakaAnalizi() {
            return {
                openSteps: [],

                toggleStep(index) {
                    if (this.openSteps.includes(index)) {
                        this.openSteps = this.openSteps.filter(s => s !== index);
                    } else {
                        this.openSteps.push(index);
                    }
                }
            }
        }
    </script>
</x-public-layout>
