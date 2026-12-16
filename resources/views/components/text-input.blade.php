@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge(['class' => 'bg-base1 border border-borderline text-ink placeholder-ink-muted/70 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg shadow-sm disabled:opacity-50 disabled:cursor-not-allowed transition']) }}>
