<section>
    <header>
        <h2 class="text-base font-semibold text-danger">{{ __('Delete account') }}</h2>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __('Once your account is deleted, all of your resources and data will be permanently removed. Download anything you want to keep before you continue.') }}
        </p>
    </header>

    <div class="mt-6" x-data @if ($errors->userDeletion->isNotEmpty()) x-init="$refs.deleteDialog.showModal()" @endif>

        <button type="button" x-on:click="$refs.deleteDialog.showModal()"
            class="rounded-lg border border-danger/40 bg-danger-surface px-4 py-2 text-sm font-semibold text-danger transition hover:border-danger focus-visible:outline-accent-400">
            {{ __('Delete account') }}
        </button>

        <dialog x-ref="deleteDialog" aria-labelledby="delete-dialog-title" aria-describedby="delete-dialog-desc"
            class="m-auto w-full max-w-md rounded-xl border border-borderline bg-base2 p-0 text-ink shadow-2xl shadow-black/60 backdrop:bg-black/60">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('delete')

                <h3 id="delete-dialog-title" class="text-base font-semibold text-ink">
                    {{ __('Delete your account?') }}
                </h3>

                <p id="delete-dialog-desc" class="mt-1 text-sm text-ink-muted">
                    {{ __('This permanently deletes your account and every resource you own. Enter your password to confirm.') }}
                </p>

                <div class="mt-6">
                    <label for="delete_password" class="dl-label">{{ __('Password') }}</label>
                    <input id="delete_password" name="password" type="password" autofocus
                        autocomplete="current-password" placeholder="{{ __('Password') }}"
                        @error('password', 'userDeletion') aria-invalid="true" aria-describedby="delete-password-error" @enderror
                        class="dl-input mt-1.5">
                    @error('password', 'userDeletion')
                        <p id="delete-password-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" x-on:click="$refs.deleteDialog.close()" class="dl-btn-ghost">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                        class="rounded-lg border border-danger bg-danger px-4 py-2 text-sm font-semibold text-base1 transition hover:brightness-110 focus-visible:outline-accent-400">
                        {{ __('Delete account') }}
                    </button>
                </div>
            </form>
        </dialog>
    </div>
</section>
