<x-public-layout>
    <!-- Background Elements -->
    <div class="fixed inset-0 z-[1] overflow-hidden pointer-events-none">
        <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[130px]" style="background-color: {{ $platform->primary_color }}"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full opacity-10 blur-[100px]" style="background-color: {{ $platform->primary_color }}"></div>
    </div>

    <div class="min-h-screen pt-32 pb-20 px-6 max-w-7xl mx-auto relative z-10" 
         x-data="{ 
            activeCategory: 'Tümü',
            sortOrder: 'desc',
            totalPoints: {{ $platform->dataPoints->count() }},
            shadowScore: {{ $shadowProfile['shadow_score'] }},
            dataPoints: {{ Js::from($platform->dataPoints->load('category', 'inferenceRules')->map(fn($dp) => [
                'id'         => $dp->id,
                'data_name'  => $dp->data_name,
                'description'=> $dp->description,
                'evidence'   => $dp->evidence_quote,
                'category'   => $dp->category->name,
                'cat_icon'   => $dp->category->icon,
                'cat_color'  => $dp->category->color,
                'weight'     => $dp->inferenceRules->sum('weight'),
                'inference'  => $dp->inferenceRules->first()?->inferred_result ?? null,
            ])) }},
            get sorted() {
                return [...this.dataPoints]
                    .filter(dp => this.activeCategory === 'Tümü' || dp.category === this.activeCategory)
                    .sort((a, b) => this.sortOrder === 'desc' ? b.weight - a.weight : a.weight - b.weight);
            },
            getWeightColor(weight) {
                if (weight >= 9) return '#dc2626'; // Kırmızı (Kritik)
                if (weight >= 7) return '#ea580c'; // Koyu Turuncu (Yüksek)
                if (weight >= 5) return '#f59e0b'; // Sarı/Turuncu (Orta)
                if (weight >= 3) return '#84cc16'; // Açık Yeşil (Düşük)
                return '#10b981'; // Zümrüt Yeşili (Çok Düşük)
            }
         }">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8 mb-12">
            <div class="flex items-center gap-6">
                <div class="w-24 h-24 rounded-3xl bg-slate-50 dark:bg-[#1e293b] flex items-center justify-center shadow-2xl border border-slate-300 dark:border-white/10 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-20" style="background: linear-gradient(135deg, {{ $platform->primary_color }}, transparent);"></div>
                    <span class="text-5xl font-bold text-slate-900 dark:text-white relative z-10">
                        <img src="{{ asset('images/logos/' . $platform->slug . '.png') }}" alt="{{ $platform->name }}" class="w-full h-full object-contain p-3 drop-shadow-lg">
                    </span>
                </div>
                
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 border border-slate-300 dark:border-white/10 text-slate-600 dark:text-gray-300 text-xs font-mono mb-3">
                        <span>Şirket:</span>
                        <span class="text-slate-900 dark:text-white font-bold">{{ $platform->company->name ?? 'Bilinmiyor' }}</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white tracking-tighter" style="font-family: var(--font-heading, 'Space Grotesk');">
                        {{ $platform->name }}
                    </h1>
                </div>
            </div>

            <!-- Shadow Score Widget -->
            <div class="bg-white/80 dark:bg-[#0f172a]/80 backdrop-blur-xl border border-slate-200 dark:border-white/5 rounded-2xl p-6 flex items-center gap-6 shadow-2xl">
                <div>
                    <p class="text-xs text-slate-400 dark:text-gray-500 font-mono mb-1 uppercase tracking-widest">Profil Riski</p>
                    <div class="text-3xl font-bold text-slate-900 dark:text-white flex items-baseline gap-1" style="font-family: var(--font-heading, 'Space Grotesk');">
                        <span x-text="shadowScore"></span><span class="text-lg text-slate-400 dark:text-gray-500">/100</span>
                    </div>
                </div>
                
                <!-- Circular Progress -->
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-gray-800" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="transition-all duration-1000 ease-out" style="color: {{ $platform->primary_color }}" stroke-dasharray="{{ $shadowProfile['shadow_score'] }}, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Sidebar -->
            <div class="lg:col-span-1 space-y-6">

                <!-- Iceberg Legend -->
                <div class="bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-2xl p-6 space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-widest">Buzdağı Modeli</h3>
                    
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 w-3 h-3 rounded-full bg-gray-400/40 flex-shrink-0 ring-2 ring-gray-400/20"></div>
                        <div>
                            <p class="text-slate-600 dark:text-gray-300 text-sm font-semibold">Yüzey</p>
                            <p class="text-slate-400 dark:text-gray-500 text-xs leading-relaxed">Platformun sizi bilgilendirdiği kısım. "Cihaz bilgisi topluyoruz" gibi genel ifadeler.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 w-3 h-3 rounded-full bg-blue-400/60 flex-shrink-0 ring-2 ring-blue-400/20"></div>
                        <div>
                            <p class="text-blue-300 text-sm font-semibold">Derinlik</p>
                            <p class="text-slate-400 dark:text-gray-500 text-xs leading-relaxed">Bu verinin gerçekte ne anlama geldiği — hakkınızda ne tahmin edilebildiği.</p>
                        </div>
                    </div>

                    <p class="text-xs text-gray-600 pt-2 border-t border-slate-200 dark:border-white/5">Her karta tıklayarak derinliğe inin.</p>
                </div>

                <!-- Category Filters -->
                <div class="bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-2xl p-4">
                    <p class="text-xs text-slate-400 dark:text-gray-500 font-mono mb-4 px-2 uppercase tracking-widest">Kategoriler</p>
                    <div class="space-y-1">
                        <button @click="activeCategory = 'Tümü'" 
                                :class="activeCategory === 'Tümü' ? 'bg-white/10 text-slate-900 dark:text-white' : 'text-slate-500 dark:text-gray-400 hover:bg-slate-100 dark:bg-white/5 hover:text-slate-900 dark:text-white'"
                                class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-colors flex justify-between items-center">
                            <span>🔍 Tümü</span>
                            <span class="bg-slate-50 dark:bg-[#1e293b] px-2 py-0.5 rounded text-xs" x-text="totalPoints"></span>
                        </button>
                        
                        @foreach($groupedData as $categoryName => $points)
                            @php $cat = $points->first()->category; @endphp
                            <button @click="activeCategory = '{{ $categoryName }}'" 
                                    :class="activeCategory === '{{ $categoryName }}' ? 'bg-white/10 text-slate-900 dark:text-white' : 'text-slate-500 dark:text-gray-400 hover:bg-slate-100 dark:bg-white/5 hover:text-slate-900 dark:text-white'"
                                    class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium transition-colors flex justify-between items-center group">
                                <span class="flex items-center gap-2">
                                    <span style="color: {{ $cat->color }}">{{ $cat->icon }}</span>
                                    {{ $categoryName }}
                                </span>
                                <span class="bg-slate-50 dark:bg-[#1e293b] px-2 py-0.5 rounded text-xs group-hover:bg-white/10 transition-colors">{{ $points->count() }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Sort Control -->
                <div class="bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-2xl p-4">
                    <p class="text-xs text-slate-400 dark:text-gray-500 font-mono mb-3 px-2 uppercase tracking-widest">Sırala</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="sortOrder = 'desc'"
                                :class="sortOrder === 'desc' ? 'bg-white/10 text-slate-900 dark:text-white border-white/20' : 'text-slate-400 dark:text-gray-500 border-slate-200 dark:border-white/5 hover:text-slate-600 dark:text-gray-300'"
                                class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all flex items-center justify-center gap-1.5">
                            <span>↓</span> En Yüksek
                        </button>
                        <button @click="sortOrder = 'asc'"
                                :class="sortOrder === 'asc' ? 'bg-white/10 text-slate-900 dark:text-white border-white/20' : 'text-slate-400 dark:text-gray-500 border-slate-200 dark:border-white/5 hover:text-slate-600 dark:text-gray-300'"
                                class="py-2.5 px-3 rounded-xl text-xs font-bold border transition-all flex items-center justify-center gap-1.5">
                            <span>↑</span> En Düşük
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Area: Data Points -->
            <div class="lg:col-span-2 space-y-3">
                <template x-for="dp in sorted" :key="dp.id">
                    <div class="bg-white/80 dark:bg-[#0f172a]/80 backdrop-blur-xl border border-slate-200 dark:border-white/5 rounded-2xl overflow-hidden shadow-lg transition-all"
                         x-data="{ expanded: false }">
                        
                        <!-- Surface Level -->
                        <div @click="expanded = !expanded" class="p-5 cursor-pointer hover:bg-slate-100 dark:hover:bg-white/[0.03] transition-colors flex items-center justify-between group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-slate-50 dark:bg-[#1e293b] border border-slate-200 dark:border-white/5 text-base flex-shrink-0" :style="`color: ${dp.cat_color}`" x-text="dp.cat_icon"></div>
                                <div>
                                    <!-- Yüzey başlık: GRİ -->
                                    <h4 class="text-gray-200 font-semibold text-sm leading-snug" x-text="dp.data_name"></h4>
                                    <p class="text-gray-600 text-xs mt-0.5" x-text="dp.category"></p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <!-- Weight badge -->
                                <div class="hidden sm:flex flex-col items-end">
                                    <span class="text-[10px] text-gray-600 font-mono uppercase">Ağırlık</span>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        <div class="flex gap-0.5">
                                            <template x-for="i in 10">
                                                <div class="w-1.5 h-3 rounded-sm transition-colors"
                                                     :class="i <= dp.weight ? 'opacity-100' : 'opacity-10'"
                                                     :style="i <= dp.weight ? `background:${getWeightColor(dp.weight)}` : 'background:#334155'"></div>
                                            </template>
                                        </div>
                                        <span class="text-xs font-bold text-slate-500 dark:text-gray-400 ml-1" x-text="`${dp.weight}/10`"></span>
                                    </div>
                                </div>

                                <div class="w-8 h-8 rounded-full border border-slate-300 dark:border-white/10 flex items-center justify-center text-slate-400 dark:text-gray-500 group-hover:text-slate-900 dark:text-white transition-all" :class="expanded ? 'bg-white/10 rotate-180' : ''">
                                    <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Deep Level -->
                        <div x-show="expanded" x-collapse>
                            <div class="px-5 pb-5 border-t border-slate-200 dark:border-white/5 pt-4 space-y-4 bg-gradient-to-b from-transparent to-black/10">
                                
                                <!-- YÜZEY bölümü — gri ton -->
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-2 h-2 rounded-full bg-gray-400/40"></div>
                                        <h5 class="text-[10px] text-slate-400 dark:text-gray-500 font-mono uppercase tracking-widest">Yüzey — Ne Toplanıyor?</h5>
                                    </div>
                                    <p class="text-slate-500 dark:text-gray-400 text-sm leading-relaxed pl-4" x-text="dp.description"></p>
                                </div>

                                <!-- Sözleşme kanıtı -->
                                <div class="relative pl-4 border-l border-gray-700/50">
                                    <h5 class="text-[10px] text-gray-600 font-mono uppercase tracking-widest mb-1.5 flex items-center gap-1.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Sözleşme Kanıtı
                                    </h5>
                                    <p class="text-gray-600 text-xs italic leading-relaxed" x-text='`"${dp.evidence}"`'></p>
                                </div>

                                <!-- DEPTh bölümü — mavi -->
                                <template x-if="dp.inference">
                                    <div class="rounded-xl p-4 border border-blue-500/15 bg-blue-500/5">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-2 h-2 rounded-full bg-blue-400/60 ring-2 ring-blue-400/20"></div>
                                            <h5 class="text-[10px] text-blue-400/80 font-mono uppercase tracking-widest flex items-center gap-1.5">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                Derinlik — Ne Anlama Geliyor?
                                            </h5>
                                        </div>
                                        <p class="text-blue-200 text-sm font-medium leading-relaxed pl-4" x-text="dp.inference"></p>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </template>

                <p x-show="sorted.length === 0" class="text-center text-gray-600 py-16">Bu kategoride veri bulunamadı.</p>
            </div>
        </div>

    </div>
</x-public-layout>
