<button
    {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-base2 border border-borderline rounded-lg font-semibold text-xs text-ink-muted uppercase tracking-widest shadow-sm hover:bg-base1 hover:text-ink hover:border-accent/50 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-base1 disabled:opacity-25 disabled:cursor-not-allowed transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
