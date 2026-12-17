@props(['status'])

@php
    $tone = match ($status) {
        'running' => 'bg-success-surface text-success',
        'stopped' => 'bg-raised text-ink-muted',
        default => 'bg-danger-surface text-danger',
    };
@endphp

<span
    {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium capitalize', $tone]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $status }}
</span>
