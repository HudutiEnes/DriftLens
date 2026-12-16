<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('resources.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted transition hover:text-accent">
                    ← Back to Resources
                </a>

                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">
                        {{ $resource->name }}
                    </h1>
                    <span
                        class="rounded-md border border-borderline bg-base1 px-2.5 py-0.5 font-mono text-xs text-ink-muted">
                        #{{ $resource->id }}
                    </span>
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
                        'bg-accent/15 text-accent border border-accent/25' =>
                            $resource->status === 'running',
                        'bg-amber-500/15 text-amber-300 border border-amber-500/25' =>
                            $resource->status === 'stopped',
                        'bg-rose-500/15 text-rose-300 border border-rose-500/25' => !in_array(
                            $resource->status,
                            ['running', 'stopped']),
                    ])>
                        {{ $resource->status }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('resources.edit', $resource->id) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-borderline bg-base1 px-3.5 py-2 text-xs font-semibold uppercase tracking-widest text-ink transition hover:border-accent/50 hover:text-accent focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-base2">
                    Edit Resource
                </a>

                <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                    onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <x-danger-button>
                        {{ __('Delete') }}
                    </x-danger-button>
                </form>
            </div>
        </div>
    </x-slot>

    {{-- Flash Feedback --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-accent/40 bg-accent/10 px-4 py-3 text-sm font-medium text-accent">
            {{ session('success') }}
        </div>
    @endif

    {{-- Compute Capacity Strip --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">CPU Cores</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resource->cpu_cores }} cores</p>
        </div>

        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Memory (RAM)</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resource->memory_mb }} MB</p>
        </div>

        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Storage</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resource->storage_gb }} GB</p>
        </div>
    </div>

    {{-- Configuration & Metadata Panel --}}
    <div class="mt-6 rounded-xl border border-borderline bg-base2 p-6 shadow-lg shadow-black/30">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-ink-muted">
            Configuration & Environment
        </h2>

        @if (!empty($resource->description))
            <p class="mt-3 rounded-lg border border-borderline bg-base1/70 p-3.5 text-sm text-ink">
                {{ $resource->description }}
            </p>
        @endif

        <dl class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-borderline bg-base1 p-3.5">
                <dt class="text-xs text-ink-muted">Resource ID</dt>
                <dd class="mt-1 font-mono text-sm font-medium text-ink">{{ $resource->id }}</dd>
            </div>

            <div class="rounded-lg border border-borderline bg-base1 p-3.5">
                <dt class="text-xs text-ink-muted">Type</dt>
                <dd class="mt-1 text-sm font-medium capitalize text-ink">{{ $resource->type }}</dd>
            </div>

            <div class="rounded-lg border border-borderline bg-base1 p-3.5">
                <dt class="text-xs text-ink-muted">Provider</dt>
                <dd class="mt-1 text-sm font-medium uppercase text-ink">{{ $resource->provider }}</dd>
            </div>

            <div class="rounded-lg border border-borderline bg-base1 p-3.5">
                <dt class="text-xs text-ink-muted">Region</dt>
                <dd class="mt-1 font-mono text-sm font-medium text-ink">{{ $resource->region }}</dd>
            </div>

            <div class="rounded-lg border border-borderline bg-base1 p-3.5 sm:col-span-2">
                <dt class="text-xs text-ink-muted">Operating System</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $resource->os }}</dd>
            </div>

            <div class="rounded-lg border border-borderline bg-base1 p-3.5 sm:col-span-2">
                <dt class="text-xs text-ink-muted">Current Status</dt>
                <dd class="mt-1 text-sm font-medium capitalize text-ink">{{ $resource->status }}</dd>
            </div>
        </dl>
    </div>
</x-app-layout>
