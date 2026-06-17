<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="themeManager()" :data-theme="theme">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="view-transition" content="same-origin">

        <title>{{ config('app.name', 'Dijital Ayna') }} | Sisteme Giriş</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function() {
                const t = localStorage.getItem('dm-theme') || 'dark';
                document.documentElement.setAttribute('data-theme', t);
            })();
        </script>

        <style>
            :root {
                --font-heading: 'Space Grotesk', sans-serif;
                --font-body: 'Inter', sans-serif;
            }
            body { background: var(--dm-bg); font-family: var(--font-body); color: var(--dm-text); }
            @view-transition { navigation: auto; }
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation-duration: 0.4s;
            }
        </style>
    </head>
    <body class="antialiased min-h-screen relative overflow-x-hidden flex flex-col" :class="theme === 'dark' ? 'selection:bg-blue-500/30' : 'selection:bg-blue-500/20'">
        <!-- Background Orbs -->
        <div class="fixed top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-600/20 blur-[120px] rounded-full pointer-events-none z-[-1]" :style="`opacity: ${theme === 'dark' ? 1 : 0.15}`"></div>
        <div class="fixed bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-cyan-600/20 blur-[120px] rounded-full pointer-events-none z-[-1]" :style="`opacity: ${theme === 'dark' ? 1 : 0.15}`"></div>
        
        <x-public-nav />
        
        <div class="flex-1 flex flex-col justify-center items-center pt-24 sm:pt-0 relative z-10 px-4">

            <div class="w-full sm:max-w-md mx-auto" style="view-transition-name: auth-form;">
                <!-- Glassmorphism Container -->
                <div class="backdrop-blur-xl rounded-3xl overflow-hidden px-8 py-10 relative" :style="`background: ${theme === 'dark' ? 'rgba(15,23,42,0.8)' : 'rgba(255,255,255,0.8)'}; border: 1px solid ${theme === 'dark' ? 'rgba(59,130,246,0.2)' : 'rgba(0,0,0,0.08)'}; box-shadow: ${theme === 'dark' ? '0 8px 40px rgba(0,0,0,0.5), 0 0 0 1px rgba(59,130,246,0.1)' : '0 8px 40px rgba(0,0,0,0.06)'};`">
                    
                    {{ $slot }}
                </div>
                
                <p class="text-center text-xs mt-8 font-mono" style="color: var(--dm-text-muted);">
                    // SİSTEME DAHİL OL
                </p>
            </div>
            
        </div>
        
        <x-public-footer />

        <script>
            function themeManager() {
                return {
                    theme: localStorage.getItem('dm-theme') || 'dark',
                    toggle() {
                        this.theme = this.theme === 'dark' ? 'light' : 'dark';
                        localStorage.setItem('dm-theme', this.theme);
                    }
                }
            }
        </script>
    </body>
</html>
