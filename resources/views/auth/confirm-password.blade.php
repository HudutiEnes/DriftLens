<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Confirm password') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __('This is a secure area. Enter your password to continue.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label for="password" class="dl-label">{{ __('Password') }}</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="current-password"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                class="dl-input mt-1.5">
            @error('password')
                <p id="password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="dl-btn-accent w-full">{{ __('Confirm') }}</button>
    </form>
</x-guest-layout>
