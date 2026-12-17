<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('resources.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted transition hover:text-accent focus-visible:outline-accent-400">
                    ← Back to resources
                </a>
                <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-ink">Edit resource</h1>
            </div>
            <span
                class="dl-num self-start rounded-md border border-borderline bg-base1 px-2.5 py-1 text-xs text-ink-muted sm:self-auto">
                #{{ $resource->id }}
            </span>
        </div>
    </x-slot>

    <div class="dl-panel mx-auto max-w-2xl p-6 sm:p-8">
        <div class="border-b border-borderline pb-4">
            <h2 class="text-base font-semibold text-ink">Resource configuration</h2>
            <p class="mt-0.5 text-sm text-ink-muted">
                Updating <span class="font-medium text-ink">{{ $resource->name }}</span>.
            </p>
        </div>

        @include('resources.partials.form', [
            'resource' => $resource,
            'action' => route('resources.update', $resource),
            'method' => 'PUT',
            'submitLabel' => 'Update resource',
            'cancelUrl' => route('resources.index'),
        ])
    </div>
</x-app-layout>
