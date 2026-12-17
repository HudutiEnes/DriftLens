<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Reset password') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __("Enter your email and we'll send you a link to choose a new password.") }}
        </p>
    </div>

    @if (session('status'))
        <p role="status"
            class="mb-4 rounded-lg border border-success/40 bg-success-surface px-3.5 py-2.5 text-sm text-success">
            {{ session('status') }}
        </p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="dl-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" required autofocus autocomplete="username"
                value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                class="dl-input mt-1.5">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="dl-btn-accent w-full">{{ __('Email reset link') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-muted">
        <a href="{{ route('login') }}"
            class="rounded font-medium text-accent transition hover:text-accent-hover focus-visible:outline-accent-400">
            {{ __('Back to log in') }}
        </a>
    </p>
</x-guest-layout>
