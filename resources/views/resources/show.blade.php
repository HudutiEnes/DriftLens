<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <a href="{{ route('resources.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted transition hover:text-accent focus-visible:outline-accent-400">
                    ← Back to resources
                </a>

                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="truncate text-2xl font-semibold tracking-tight text-ink">{{ $resource->name }}</h1>
                    <span
                        class="dl-num rounded-md border border-borderline bg-base1 px-2.5 py-0.5 text-xs text-ink-muted">
                        #{{ $resource->id }}
                    </span>
                    <x-status-badge :status="$resource->status" />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2" x-data>
                <a href="{{ route('resources.edit', $resource) }}" class="dl-btn-ghost">Edit</a>

                <form method="POST" action="{{ route('resources.destroy', $resource) }}"
                    @submit="if (! confirm({{ Js::from('Delete ' . $resource->name . '? This cannot be undone.') }})) $event.preventDefault()">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-lg border border-danger/40 bg-danger-surface px-4 py-2 text-sm font-medium text-danger transition hover:border-danger focus-visible:outline-accent-400">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div role="status"
            class="mb-6 rounded-xl border border-accent/40 bg-accent/10 px-4 py-3 text-sm font-medium text-accent">
            {{ session('success') }}
        </div>
    @endif

    {{-- Capacity --}}
    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        @foreach ([['CPU cores', $resource->cpu_cores . ' cores'], ['Memory', number_format($resource->memory_mb) . ' MB'], ['Storage', number_format($resource->storage_gb) . ' GB']] as [$label, $value])
            <div class="dl-panel p-4">
                <dt class="text-xs font-medium uppercase tracking-wider text-ink-muted">{{ $label }}</dt>
                <dd class="dl-num mt-1 text-xl font-semibold text-ink">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Configuration --}}
    <section class="dl-panel mt-6 p-6" aria-labelledby="config-heading">
        <h2 id="config-heading" class="text-sm font-semibold uppercase tracking-wider text-ink-muted">Configuration</h2>

        <p class="mt-3 rounded-lg border border-borderline bg-base1/70 p-3.5 text-sm text-ink">
            @if (filled($resource->description))
                {{ $resource->description }}
            @else
                <span class="text-ink-muted">No description. Add one from the edit page to note this machine's
                    purpose.</span>
            @endif
        </p>

        <dl class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['Type', \Illuminate\Support\Str::headline($resource->type)], ['Provider', strtoupper($resource->provider)], ['Region', $resource->region], ['Operating system', $resource->os]] as [$label, $value])
                <div class="rounded-lg border border-borderline bg-base1 p-3.5">
                    <dt class="text-xs text-ink-muted">{{ $label }}</dt>
                    <dd class="dl-num mt-1 text-sm font-medium text-ink">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Metrics placeholder (built later) --}}
    <section class="dl-panel mt-6 p-6" aria-labelledby="metrics-heading">
        <h2 id="metrics-heading" class="text-sm font-semibold uppercase tracking-wider text-ink-muted">Metrics</h2>
        <div class="mt-4 rounded-lg border border-dashed border-field p-8 text-center">
            <p class="text-sm font-medium text-ink">No metrics collected yet</p>
            <p class="mt-1 text-sm text-ink-muted">CPU, RAM, and network readings for this resource will appear here.
            </p>
        </div>
    </section>

    {{-- Alerts placeholder (built later) --}}
    <section class="dl-panel mt-6 p-6" aria-labelledby="alerts-heading">
        <h2 id="alerts-heading" class="text-sm font-semibold uppercase tracking-wider text-ink-muted">Alerts</h2>
        <div class="mt-4 rounded-lg border border-dashed border-field p-8 text-center">
            <p class="text-sm font-medium text-ink">No alerts for this resource</p>
            <p class="mt-1 text-sm text-ink-muted">Drift alerts for this machine will be listed here.</p>
        </div>
    </section>
</x-app-layout>
