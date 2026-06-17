<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-slate-900 dark:text-white">
            {{ __('Hesabı Sil') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">
            {{ __('Hesabınız silindiğinde, tüm kaynakları ve verileri kalıcı olarak silinir. Lütfen hesabınızı silmeden önce saklamak istediğiniz veri veya bilgileri indirin.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-500"
    >{{ __('Hesabı Sil') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white dark:bg-[#0f172a] border border-blue-500/20">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-slate-900 dark:text-white">
                {{ __('Hesabınızı silmek istediğinize emin misiniz?') }}
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">
                {{ __('Hesabınız silindiğinde tüm verileriniz kalıcı olarak yok edilir. Silme işlemini onaylamak için lütfen şifrenizi girin.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Şifre') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 bg-slate-100 dark:bg-white/5 border-gray-600 focus:border-red-500 focus:ring-red-500"
                    placeholder="{{ __('Şifre') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')" class="bg-gray-800 text-slate-600 dark:text-gray-300 hover:bg-gray-700 hover:text-slate-900 dark:text-white border-gray-600">
                    {{ __('İptal') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-red-600 hover:bg-red-500">
                    {{ __('Hesabı Sil') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
