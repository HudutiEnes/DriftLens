<section>
    <header>
        <h2 class="text-base font-semibold text-ink">{{ __('Profile information') }}</h2>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __("Update your account's name and email address.") }}
        </p>
    </header>

    {{-- Lives outside the main form; the resend button targets it with the form attribute --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="dl-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" required autofocus autocomplete="name"
                value="{{ old('name', $user->name) }}"
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="dl-input mt-1.5">
            @error('name')
                <p id="name-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="dl-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" required autocomplete="username"
                value="{{ old('email', $user->email) }}"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="dl-input mt-1.5">
            @error('email')
                <p id="email-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-2 text-sm text-ink">
                    <p>
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" type="submit"
                            class="rounded underline text-ink-muted transition hover:text-accent focus-visible:outline-accent-400">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="dl-btn-accent">{{ __('Save') }}</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-success" role="status">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
