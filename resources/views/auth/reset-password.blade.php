<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Choose a new password') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Pick a long, random password you do not use elsewhere.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="dl-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" required autofocus autocomplete="username"
                value="{{ old('email', $request->email) }}"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="dl-input mt-1.5">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="dl-label">{{ __('New password') }}</label>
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

        <button type="submit" class="dl-btn-accent w-full">{{ __('Reset password') }}</button>
    </form>
</x-guest-layout>
