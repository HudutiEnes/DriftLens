<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('resources.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted transition hover:text-accent focus-visible:outline-accent-400">
                ← Back to resources
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-ink">Create resource</h1>
        </div>
    </x-slot>

    <div class="dl-panel mx-auto max-w-2xl p-6 sm:p-8">
        <div class="border-b border-borderline pb-4">
            <h2 class="text-base font-semibold text-ink">Resource provisioning</h2>
            <p class="mt-0.5 text-sm text-ink-muted">Configure compute, location, and state parameters.</p>
        </div>

        @include('resources.partials.form', [
            'resource' => new \App\Models\Resource(),
            'action' => route('resources.store'),
            'method' => 'POST',
            'submitLabel' => 'Create resource',
            'cancelUrl' => route('resources.index'),
        ])
    </div>
</x-app-layout>
