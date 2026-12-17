<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Profile') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Manage your account details and security.') }}</p>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">
        <section class="dl-panel p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="dl-panel p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </section>

        <section class="dl-panel p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
