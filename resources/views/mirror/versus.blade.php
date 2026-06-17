<x-public-layout>
    <!-- Background -->
    <div class="fixed inset-0 z-[1] overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[70%] h-[70%] rounded-full opacity-20 blur-[120px]" style="background: radial-gradient(circle, {{ $platformA ? $platformA->primary_color : '#9333ea' }} 0%, transparent 70%);"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60%] h-[60%] rounded-full opacity-15 blur-[100px]" style="background: radial-gradient(circle, {{ $platformB ? $platformB->primary_color : '#db2777' }} 0%, transparent 70%);"></div>
    </div>

    <div class="min-h-screen pt-32 pb-20 px-4 sm:px-6 max-w-7xl mx-auto relative z-10">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-100 dark:bg-white/5 border border-slate-300 dark:border-white/10 text-slate-600 dark:text-gray-300 text-xs font-bold tracking-widest mb-6 uppercase">
                Kıyaslama Arenası
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 dark:text-white mb-4 tracking-tighter" style="font-family: var(--font-heading, 'Space Grotesk');">
                Platformları Karşılaştır
            </h1>
            <p class="text-slate-500 dark:text-gray-400 max-w-2xl mx-auto text-sm md:text-base">Hangi platformun sizden hangi verileri topladığını ve hangi verilerin ortak olduğunu net bir şekilde görün.</p>
        </div>

        <!-- Selection Form -->
        <form action="{{ route('versus') }}" method="GET" class="bg-white/80 dark:bg-[#0f172a]/80 backdrop-blur-xl border border-slate-200 dark:border-white/5 rounded-3xl p-6 md:p-8 mb-16 shadow-2xl flex flex-col lg:flex-row items-center justify-center gap-6 lg:gap-12 relative z-20">
            <!-- Platform A -->
            <div class="w-full lg:w-72">
                <label class="block text-[10px] text-slate-400 dark:text-gray-500 font-mono mb-2 uppercase tracking-widest pl-1">1. Platform</label>
                <div class="relative">
                    <select name="a" class="w-full bg-slate-50 dark:bg-[#1e293b] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white rounded-2xl px-5 py-4 focus:ring-2 focus:ring-white/20 focus:border-transparent outline-none transition-all font-medium text-lg cursor-pointer">
                        @foreach($platforms as $p)
                            <option value="{{ $p->slug }}" {{ request('a') === $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>

                </div>
            </div>

            <!-- VS Badge -->
            <div class="w-14 h-14 rounded-full bg-slate-50 dark:bg-[#1e293b] border-2 border-white dark:border-[#0f172a] flex items-center justify-center text-slate-900 dark:text-white font-bold text-lg shadow-xl flex-shrink-0 z-10 lg:mt-6 mt-2 mb-2 relative">
                <div class="absolute inset-0 rounded-full border border-slate-300 dark:border-white/10"></div>
                VS
            </div>

            <!-- Platform B -->
            <div class="w-full lg:w-72">
                <label class="block text-[10px] text-slate-400 dark:text-gray-500 font-mono mb-2 uppercase tracking-widest pl-1">2. Platform</label>
                <div class="relative">
                    <select name="b" class="w-full bg-slate-50 dark:bg-[#1e293b] border border-slate-300 dark:border-white/10 text-slate-900 dark:text-white rounded-2xl px-5 py-4 focus:ring-2 focus:ring-white/20 focus:border-transparent outline-none transition-all font-medium text-lg cursor-pointer">
                        @foreach($platforms as $p)
                            <option value="{{ $p->slug }}" {{ request('b') === $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>

                </div>
            </div>

            <div class="w-full lg:w-auto mt-4 lg:mt-6">
                <button type="submit" class="w-full lg:w-auto px-8 py-4 bg-white text-black font-bold rounded-2xl hover:bg-gray-200 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-white/10 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Karşılaştır
                </button>
            </div>
        </form>

        <!-- Comparison Results -->
        @if($platformA && $platformB && !empty($comparison))
            
            <!-- Profiles Header -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-16 max-w-4xl mx-auto relative">
                
                <!-- Connection Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 left-24 right-24 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-y-1/2 z-0"></div>

                <!-- Platform A Avatar -->
                <div class="flex flex-col items-center z-10">
                    <div class="w-24 h-24 rounded-3xl bg-slate-50 dark:bg-[#1e293b] flex items-center justify-center shadow-2xl border-2 mb-4 relative overflow-hidden group" style="border-color: {{ $platformA->primary_color }}40">
                        <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition-opacity" style="background: linear-gradient(135deg, {{ $platformA->primary_color }}, transparent);"></div>
                        <img src="{{ asset('images/logos/' . $platformA->slug . '.png') }}" alt="{{ $platformA->name }}" class="w-12 h-12 object-contain drop-shadow-lg relative z-10">
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $platformA->name }}</h2>
                    <p class="text-sm text-slate-400 dark:text-gray-500 font-mono mt-1">{{ $platformA->dataPoints->count() }} Veri Noktası</p>
                </div>

                <!-- Center VS Icon -->
                <div class="w-12 h-12 rounded-full bg-white dark:bg-[#0f172a] border border-slate-300 dark:border-white/10 flex items-center justify-center text-slate-400 dark:text-gray-500 z-10 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                </div>

                <!-- Platform B Avatar -->
                <div class="flex flex-col items-center z-10">
                    <div class="w-24 h-24 rounded-3xl bg-slate-50 dark:bg-[#1e293b] flex items-center justify-center shadow-2xl border-2 mb-4 relative overflow-hidden group" style="border-color: {{ $platformB->primary_color }}40">
                        <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition-opacity" style="background: linear-gradient(135deg, {{ $platformB->primary_color }}, transparent);"></div>
                        <img src="{{ asset('images/logos/' . $platformB->slug . '.png') }}" alt="{{ $platformB->name }}" class="w-12 h-12 object-contain drop-shadow-lg relative z-10">
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $platformB->name }}</h2>
                    <p class="text-sm text-slate-400 dark:text-gray-500 font-mono mt-1">{{ $platformB->dataPoints->count() }} Veri Noktası</p>
                </div>
            </div>

            <!-- Data Breakdown -->
            <div class="space-y-6">
                @foreach($comparison as $category => $data)
                    @if(count($data['shared']) > 0 || count($data['only_a']) > 0 || count($data['only_b']) > 0)
                        <div class="bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-3xl overflow-hidden">
                            
                            <!-- Category Title -->
                            <div class="px-6 py-4 border-b border-slate-200 dark:border-white/5 bg-slate-100 dark:bg-white/[0.02]">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white tracking-wide flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    {{ $category }}
                                </h3>
                            </div>

                            <!-- 3 Column Intersection Layout -->
                            <div class="grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-white/5">
                                
                                <!-- ONLY A -->
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-4">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $platformA->primary_color }}"></div>
                                        <span class="text-[10px] text-slate-400 dark:text-gray-500 font-mono uppercase tracking-widest">Sadece {{ $platformA->name }}</span>
                                    </div>
                                    @if(count($data['only_a']) > 0)
                                        <ul class="space-y-2">
                                            @foreach($data['only_a'] as $item)
                                                <li class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-white/[0.02] border border-slate-200 dark:border-white/[0.05] text-sm text-slate-600 dark:text-gray-300 flex items-start gap-2">
                                                    <span class="mt-1 flex-shrink-0" style="color: {{ $platformA->primary_color }}">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                    </span>
                                                    {{ $item }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-xs text-gray-600 italic px-2">Özel bir veri yok.</p>
                                    @endif
                                </div>

                                <!-- SHARED (CENTER) -->
                                <div class="p-6 bg-slate-50 dark:bg-white/[0.01]">
                                    <div class="flex items-center justify-center gap-2 mb-4">
                                        <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                                        <span class="text-[10px] text-yellow-500/80 font-mono uppercase tracking-widest">Her İkisi (Kesişim)</span>
                                    </div>
                                    @if(count($data['shared']) > 0)
                                        <ul class="space-y-2">
                                            @foreach($data['shared'] as $item)
                                                <li class="px-3 py-2 rounded-xl bg-yellow-50 dark:bg-yellow-500/10 border border-yellow-300 dark:border-yellow-500/20 text-sm text-yellow-900 dark:text-yellow-100/90 flex items-start gap-2 text-center justify-center shadow-sm dark:shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)]">
                                                    {{ $item }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-xs text-gray-600 italic px-2 text-center">Ortak veri noktası bulunmuyor.</p>
                                    @endif
                                </div>

                                <!-- ONLY B -->
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-4 justify-end lg:justify-start">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $platformB->primary_color }}"></div>
                                        <span class="text-[10px] text-slate-400 dark:text-gray-500 font-mono uppercase tracking-widest">Sadece {{ $platformB->name }}</span>
                                    </div>
                                    @if(count($data['only_b']) > 0)
                                        <ul class="space-y-2">
                                            @foreach($data['only_b'] as $item)
                                                <li class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-white/[0.02] border border-slate-200 dark:border-white/[0.05] text-sm text-slate-600 dark:text-gray-300 flex items-start gap-2 text-right lg:text-left justify-end lg:justify-start">
                                                    <span class="mt-1 flex-shrink-0 lg:hidden" style="color: {{ $platformB->primary_color }}">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                    </span>
                                                    {{ $item }}
                                                    <span class="mt-1 flex-shrink-0 hidden lg:block" style="color: {{ $platformB->primary_color }}">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-xs text-gray-600 italic px-2 text-right lg:text-left">Özel bir veri yok.</p>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            
        @elseif(request()->has('a') && request()->has('b'))
            <div class="text-center py-20 bg-white/60 dark:bg-[#0f172a]/60 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-3xl">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Karşılaştırılacak Veri Bulunamadı</h3>
                <p class="text-slate-400 dark:text-gray-500 text-sm">Seçtiğiniz platformlar için henüz detaylı veri girişi yapılmamış olabilir.</p>
            </div>
        @endif

    </div>
</x-public-layout>
