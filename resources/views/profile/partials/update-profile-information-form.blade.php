<section>
    <header>
        <h2 class="text-lg font-medium text-slate-900 dark:text-white">
            {{ __('Profil Bilgileri') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">
            {{ __("Hesabınızın profil bilgilerini ve e-posta adresini güncelleyin.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Ad Soyad')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-slate-100 dark:bg-white/5 border-gray-600 focus:border-blue-500 focus:ring-blue-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('E-posta')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-slate-100 dark:bg-white/5 border-gray-600 focus:border-blue-500 focus:ring-blue-500" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-600 dark:text-gray-300">
                        {{ __('E-posta adresiniz doğrulanmamış.') }}

                        <button form="send-verification" class="underline text-sm text-slate-500 dark:text-gray-400 hover:text-slate-900 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('Doğrulama e-postasını tekrar göndermek için buraya tıklayın.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-400">
                            {{ __('E-posta adresinize yeni bir doğrulama bağlantısı e-postası gönderildi.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-blue-600 hover:bg-blue-500 tracking-wide">{{ __('Kaydet') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400 font-medium"
                >{{ __('Kaydedildi.') }}</p>
            @endif
        </div>
    </form>
</section>
