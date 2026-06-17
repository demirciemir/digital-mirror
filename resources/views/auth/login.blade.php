<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-10">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight" style="font-family: var(--font-heading);">Giriş Yap</h2>
        <p class="text-sm text-slate-500 dark:text-gray-400 mt-2">Dijital aynanızı görüntülemek için devam edin</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-2">E-posta Adresi</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3.5 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body" 
                   placeholder="isim@ornek.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-sm font-medium text-slate-600 dark:text-gray-300">Şifre</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                        Şifremi unuttum?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3.5 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body" 
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center pt-2">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-slate-100 dark:bg-white/5 text-blue-500 focus:ring-blue-500 focus:ring-offset-gray-900 transition-all cursor-pointer">
            <label for="remember_me" class="ml-2 text-sm text-slate-500 dark:text-gray-400 cursor-pointer">Beni hatırla</label>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-blue-500 to-cyan-600 text-slate-900 dark:text-white font-semibold rounded-xl px-4 py-4 hover:shadow-[0_0_25px_rgba(59,130,246,0.5)] transform hover:-translate-y-[1px] transition-all outline-none text-[0.95rem] tracking-wide relative overflow-hidden group">
                <span class="relative z-10">SİSTEME GİRİŞ YAP</span>
                <div class="absolute inset-0 bg-white/20 transform -translate-x-full group-hover:translate-x-full transition-transform duration-500 ease-in-out"></div>
            </button>
        </div>
        
        <div class="text-center pt-6 mt-6 border-t border-slate-200 dark:border-white/5">
            <span class="text-sm text-slate-500 dark:text-gray-400">Hesabınız yok mu?</span>
            <a href="{{ route('register') }}" class="text-sm font-medium text-blue-400 hover:text-blue-300 ml-1 transition-colors group">
                Hesap Oluştur <span class="inline-block transform group-hover:translate-x-1 transition-transform">→</span>
            </a>
        </div>
    </form>
</x-guest-layout>
