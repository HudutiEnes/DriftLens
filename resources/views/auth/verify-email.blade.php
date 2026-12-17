<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Verify your email') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __("We sent a verification link to your email. Click it to activate your account. If you didn't get it, we'll send another.") }}
        </p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <p role="status"
            class="mb-4 rounded-lg border border-success/40 bg-success-surface px-3.5 py-2.5 text-sm text-success">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </p>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="dl-btn-accent w-full sm:w-auto">{{ __('Resend verification email') }}</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full rounded text-sm text-ink-muted underline transition hover:text-accent focus-visible:outline-accent-400 sm:w-auto">
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
