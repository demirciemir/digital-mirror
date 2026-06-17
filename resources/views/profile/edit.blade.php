<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 dark:text-white leading-tight font-heading" style="font-family: var(--font-heading, 'Space Grotesk');">
            {{ __('Profilim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-[#0f172a] border border-blue-500/20 shadow-[0_8px_30px_rgba(0,0,0,0.5)] sm:rounded-2xl backdrop-blur-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-[#0f172a] border border-blue-500/20 shadow-[0_8px_30px_rgba(0,0,0,0.5)] sm:rounded-2xl backdrop-blur-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-[#0f172a] border border-blue-500/20 shadow-[0_8px_30px_rgba(0,0,0,0.5)] sm:rounded-2xl backdrop-blur-xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
