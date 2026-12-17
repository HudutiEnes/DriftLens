<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Log in') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Sign in to monitor your machines.') }}</p>
    </div>

    @if (session('status'))
        <p role="status"
            class="mb-4 rounded-lg border border-success/40 bg-success-surface px-3.5 py-2.5 text-sm text-success">
            {{ session('status') }}
        </p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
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

        <div>
            <label for="password" class="dl-label">{{ __('Password') }}</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                class="dl-input mt-1.5">
            @error('password')
                <p id="password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-ink-muted">
                <input id="remember_me" name="remember" type="checkbox"
                    class="h-4 w-4 rounded border-field bg-base1 text-accent focus:ring-accent focus:ring-offset-base2">
                {{ __('Remember me') }}
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="rounded text-sm text-ink-muted underline transition hover:text-accent focus-visible:outline-accent-400">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <button type="submit" class="dl-btn-accent w-full">{{ __('Log in') }}</button>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-ink-muted">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}"
                class="rounded font-medium text-accent transition hover:text-accent-hover focus-visible:outline-accent-400">
                {{ __('Create one') }}
            </a>
        </p>
    @endif
</x-guest-layout>
