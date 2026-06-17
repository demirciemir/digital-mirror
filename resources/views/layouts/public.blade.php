<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="themeManager()" :data-theme="theme">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dijital Ayna') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Anti-FOUC: apply theme before paint -->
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
            ::view-transition-old(topnav),
            ::view-transition-new(topnav) {
                animation-duration: 0.3s;
            }
            .bg-glow {
                view-transition-name: none;
            }
        </style>
    </head>
    <body class="antialiased min-h-screen relative overflow-x-hidden flex flex-col" :class="theme === 'dark' ? 'selection:bg-blue-500/30' : 'selection:bg-blue-500/20'">
        <x-public-nav />
        <div class="flex-1 flex flex-col">
            {{ $slot }}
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
