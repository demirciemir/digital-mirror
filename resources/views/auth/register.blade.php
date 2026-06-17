<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight" style="font-family: var(--font-heading);">Kayıt Ol</h2>
        <p class="text-sm text-slate-500 dark:text-gray-400 mt-2">Deneyime başlamak için profilinizi yaratın</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-1.5">Ad Soyad</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-1.5">E-posta</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body"
                   placeholder="isim@ornek.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-1.5">Şifre</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-600 dark:text-gray-300 mb-1.5">Şifre Tekrarı</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                   class="w-full bg-slate-100 dark:bg-white/5 border border-blue-500/20 rounded-xl px-4 py-3 text-slate-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-body"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-blue-500 to-cyan-600 text-slate-900 dark:text-white font-semibold rounded-xl px-4 py-4 hover:shadow-[0_0_25px_rgba(59,130,246,0.5)] transform hover:-translate-y-[1px] transition-all outline-none text-[0.95rem] tracking-wide relative overflow-hidden group">
                <span class="relative z-10">HESAP OLUŞTUR</span>
                <div class="absolute inset-0 bg-white/20 transform -translate-x-full group-hover:translate-x-full transition-transform duration-500 ease-in-out"></div>
            </button>
        </div>
        
        <div class="text-center pt-6 mt-6 border-t border-slate-200 dark:border-white/5">
            <span class="text-sm text-slate-500 dark:text-gray-400">Zaten hesabınız var mı?</span>
            <a href="{{ route('login') }}" class="text-sm font-medium text-blue-400 hover:text-blue-300 ml-1 transition-colors group">
                <span class="inline-block transform group-hover:-translate-x-1 transition-transform">←</span> Giriş Yap
            </a>
        </div>
    </form>
</x-guest-layout>
