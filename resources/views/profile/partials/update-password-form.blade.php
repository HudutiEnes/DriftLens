<section>
    <header>
        <h2 class="text-base font-semibold text-ink">{{ __('Update password') }}</h2>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __('Use a long, random password to keep your account secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="dl-label">{{ __('Current password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password"
                autocomplete="current-password"
                @error('current_password', 'updatePassword') aria-invalid="true" aria-describedby="current-password-error" @enderror
                class="dl-input mt-1.5">
            @error('current_password', 'updatePassword')
                <p id="current-password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="dl-label">{{ __('New password') }}</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                @error('password', 'updatePassword') aria-invalid="true" aria-describedby="new-password-error" @enderror
                class="dl-input mt-1.5">
            @error('password', 'updatePassword')
                <p id="new-password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="dl-label">{{ __('Confirm password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                autocomplete="new-password"
                @error('password_confirmation', 'updatePassword') aria-invalid="true" aria-describedby="confirm-password-error" @enderror
                class="dl-input mt-1.5">
            @error('password_confirmation', 'updatePassword')
                <p id="confirm-password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="dl-btn-accent">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-success" role="status">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
