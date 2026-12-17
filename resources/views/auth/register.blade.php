<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Create account') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Start tracking configuration drift across your servers.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="dl-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" required autofocus autocomplete="name"
                value="{{ old('name') }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                class="dl-input mt-1.5">
            @error('name')
                <p id="name-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="dl-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" required autocomplete="username"
                value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                class="dl-input mt-1.5">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="dl-label">{{ __('Password') }}</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                class="dl-input mt-1.5">
            @error('password')
                <p id="password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="dl-label">{{ __('Confirm password') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                autocomplete="new-password"
                @error('password_confirmation') aria-invalid="true" aria-describedby="password-confirm-error" @enderror
                class="dl-input mt-1.5">
            @error('password_confirmation')
                <p id="password-confirm-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="dl-btn-accent w-full">{{ __('Register') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-muted">
        {{ __('Already registered?') }}
        <a href="{{ route('login') }}"
            class="rounded font-medium text-accent transition hover:text-accent-hover focus-visible:outline-accent-400">
            {{ __('Log in') }}
        </a>
    </p>
</x-guest-layout>
