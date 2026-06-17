<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight tracking-tighter" style="font-family: var(--font-heading, 'Space Grotesk'); letter-spacing: -0.02em;">
                {{ __('Dijital Ayna — Kontrol Paneli') }}
            </h2>
            
            <!-- User Dropdown Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = ! open" class="flex items-center gap-2 text-sm font-medium text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:text-white transition-colors focus:outline-none bg-slate-100 dark:bg-white/5 border border-slate-300 dark:border-white/10 px-3 py-1.5 rounded-xl hover:border-blue-500/50">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-slate-900 dark:text-white text-xs font-bold shadow-inner">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span>{{ Auth::user()->name }}</span>
                    <svg class="fill-current h-4 w-4 ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <!-- Dropdown Content -->
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-3 w-48 rounded-xl shadow-[0_8px_30px_rgba(0,0,0,0.5)] z-50 bg-white dark:bg-[#0f172a] border border-blue-500/30 overflow-hidden"
                     style="display: none;">
                    
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:bg-white/5 hover:text-slate-900 dark:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Profilim
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-3 text-sm text-red-400 hover:bg-slate-100 dark:bg-white/5 hover:text-red-300 transition-colors border-t border-slate-200 dark:border-white/5 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Çıkış Yap
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12" style="min-height: calc(100vh - 200px); background: #080810;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Banner -->
            <div style="
                background: linear-gradient(135deg, rgba(59,130,246,0.12), rgba(139,92,246,0.06));
                border: 1px solid rgba(59,130,246,0.25);
                border-radius: 20px;
                padding: 40px;
                margin-bottom: 32px;
                position: relative;
                overflow: hidden;
            ">
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.75rem; font-weight: 700; color: white; letter-spacing: -0.02em;">
                    Hoş geldin, {{ Auth::user()->name }}! 👋
                </div>
            </div>

            <!-- Sprint Progress Row -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
                <a href="{{ route('persona.show') }}" style="background: #0f0f1a; border: 1px solid rgba(59,130,246,0.5); border-radius: 14px; padding: 24px; text-decoration: none; display: block; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 20px rgba(59,130,246,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <div style="font-size: 1.75rem; margin-bottom: 8px;">🍪</div>
                    <div style="font-family: 'Space Grotesk', sans-serif; font-weight: 600; color: white; font-size: 0.95rem; margin-bottom: 4px;">Gölge Profiliniz</div>
                    <div style="font-size: 0.75rem; color: #10b981;">Simülasyonu Gör →</div>
                </a>
                <a href="{{ route('mirror.index') }}" style="background: #0f0f1a; border: 1px solid rgba(59,130,246,0.5); border-radius: 14px; padding: 24px; text-decoration: none; display: block; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 20px rgba(59,130,246,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <div style="font-size: 1.75rem; margin-bottom: 8px;">🪞</div>
                    <div style="font-family: 'Space Grotesk', sans-serif; font-weight: 600; color: white; font-size: 0.95rem; margin-bottom: 4px;">Dijital Ayna</div>
                    <div style="font-size: 0.75rem; color: #3b82f6;">Görüntüle →</div>
                </a>
                <a href="{{ route('versus') }}?a=whatsapp&b=instagram" style="background: #0f0f1a; border: 1px solid rgba(168,85,247,0.5); border-radius: 14px; padding: 24px; text-decoration: none; display: block; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 20px rgba(168,85,247,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <div style="font-size: 1.75rem; margin-bottom: 8px;">⚔️</div>
                    <div style="font-family: 'Space Grotesk', sans-serif; font-weight: 600; color: white; font-size: 0.95rem; margin-bottom: 4px;">Kıyaslama Modu</div>
                    <div style="font-size: 0.75rem; color: #a855f7;">Kıyasla →</div>
                </a>
            </div>


        </div>
    </div>
</x-app-layout>
