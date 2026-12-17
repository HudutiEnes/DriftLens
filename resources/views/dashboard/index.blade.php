<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Dashboard') }}</h1>
                <p class="mt-1 text-sm text-ink-muted">Welcome back, {{ Auth::user()->name }}.</p>
            </div>
            <span
                class="inline-flex w-fit items-center gap-2 rounded-full border border-accent/25 bg-accent/10 px-2.5 py-1 text-xs font-medium text-accent">
                <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                DriftLens
            </span>
        </div>
    </x-slot>

    <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ([['Total resources', $stats['total'] ?? 0, 'text-ink'], ['Running', $stats['running'] ?? 0, 'text-success'], ['Stopped', $stats['stopped'] ?? 0, 'text-ink-muted'], ['Active alerts', $stats['alerts'] ?? 0, 'text-danger']] as [$label, $value, $tone])
            <div class="dl-panel p-4">
                <dt class="text-xs font-medium uppercase tracking-wider text-ink-muted">{{ $label }}</dt>
                <dd class="dl-num mt-1 text-xl font-semibold {{ $tone }}">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="dl-panel p-6" aria-labelledby="recent-alerts">
            <h2 id="recent-alerts" class="text-sm font-semibold uppercase tracking-wider text-ink-muted">Recent alerts
            </h2>
            <div class="mt-4 rounded-lg border border-dashed border-field p-8 text-center">
                <p class="text-sm font-medium text-ink">No alerts detected</p>
                <p class="mt-1 text-sm text-ink-muted">Drift alerts will appear here once detection runs.</p>
            </div>
        </section>

        <section class="dl-panel p-6" aria-labelledby="recent-activity">
            <h2 id="recent-activity" class="text-sm font-semibold uppercase tracking-wider text-ink-muted">Recent
                resource activity</h2>
            @forelse ($recentResources ?? [] as $resource)
                <ul class="mt-4 divide-y divide-borderline">
                    <li class="flex items-center justify-between py-3">
                        <a href="{{ route('resources.show', $resource) }}"
                            class="text-sm font-medium text-ink hover:text-accent">{{ $resource->name }}</a>
                        <x-status-badge :status="$resource->status" />
                    </li>
                </ul>
            @empty
                <div class="mt-4 rounded-lg border border-dashed border-field p-8 text-center">
                    <p class="text-sm font-medium text-ink">No resources registered yet</p>
                    <a href="{{ route('resources.create') }}" class="dl-btn-accent mt-4">Register a resource</a>
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>
