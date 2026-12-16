<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-ink">
                    {{ __('Resources') }}
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Compute nodes, regions, operating systems, and capacity across all machines.
                </p>
            </div>

            <a href="{{ route('resources.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#9B8EFF] focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-base2">
                + Create Resource
            </a>
        </div>
    </x-slot>

    {{-- Flash Feedback --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-accent/40 bg-accent/10 px-4 py-3 text-sm font-medium text-accent">
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Total Machines</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resources->count() }}</p>
        </div>

        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Running</p>
            <p class="mt-1 text-xl font-semibold text-accent">
                {{ $resources->where('status', 'running')->count() }}
            </p>
        </div>

        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Total vCPUs</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resources->sum('cpu_cores') }}</p>
        </div>

        <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-sm shadow-black/20">
            <p class="text-xs font-medium uppercase tracking-wider text-ink-muted">Total Storage</p>
            <p class="mt-1 text-xl font-semibold text-ink">{{ $resources->sum('storage_gb') }} GB</p>
        </div>
    </div>

    @if ($resources->isEmpty())
        <div class="mt-6 rounded-xl border border-borderline bg-base2 p-10 text-center shadow-lg shadow-black/30">
            <p class="text-base font-medium text-ink">No resources found yet</p>
            <p class="mt-1 text-sm text-ink-muted">Add your first machine or cloud resource to start tracking it.</p>
            <a href="{{ route('resources.create') }}"
                class="mt-4 inline-flex items-center justify-center rounded-lg bg-accent px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#9B8EFF] focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-base2">
                Create Resource
            </a>
        </div>
    @else
        {{-- Mobile Card Layout (< md) --}}
        <div class="mt-6 space-y-4 md:hidden">
            @foreach ($resources as $resource)
                <div class="rounded-xl border border-borderline bg-base2 p-4 shadow-md shadow-black/30">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="font-mono text-xs text-ink-muted">#{{ $resource->id }}</span>
                            <h2 class="text-base font-semibold text-ink">
                                <a href="{{ route('resources.show', $resource->id) }}"
                                    class="hover:text-accent transition">
                                    {{ $resource->name }}
                                </a>
                            </h2>
                            <p class="text-xs text-ink-muted">
                                {{ strtoupper($resource->provider) }} · {{ $resource->region }} · {{ $resource->os }}
                            </p>
                        </div>

                        <span @class([
                            'rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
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

                    <dl
                        class="mt-4 grid grid-cols-3 gap-2 rounded-lg border border-borderline bg-base1 p-3 text-center">
                        <div>
                            <dt class="text-[11px] text-ink-muted">CPU</dt>
                            <dd class="text-sm font-medium text-ink">{{ $resource->cpu_cores }} cores</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-ink-muted">RAM</dt>
                            <dd class="text-sm font-medium text-ink">{{ $resource->memory_mb }} MB</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-ink-muted">Storage</dt>
                            <dd class="text-sm font-medium text-ink">{{ $resource->storage_gb }} GB</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-borderline pt-3">
                        <a href="{{ route('resources.show', $resource->id) }}"
                            class="rounded-lg border border-borderline bg-base1 px-3 py-1.5 text-xs font-medium text-ink transition hover:border-accent/50 hover:text-accent">
                            View
                        </a>
                        <a href="{{ route('resources.edit', $resource->id) }}"
                            class="rounded-lg border border-borderline bg-base1 px-3 py-1.5 text-xs font-medium text-ink transition hover:border-accent/50 hover:text-accent">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                            onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="rounded-lg border border-rose-500/40 bg-rose-950/40 px-3 py-1.5 text-xs font-medium text-rose-300 transition hover:bg-rose-900/50">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Desktop Table Layout (md+) --}}
        <div
            class="mt-6 hidden overflow-x-auto rounded-xl border border-borderline bg-base2 shadow-lg shadow-black/30 md:block">
            <table class="min-w-full divide-y divide-borderline text-left text-sm">
                <thead class="bg-base1/70 text-xs font-medium uppercase tracking-wider text-ink-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3.5">ID</th>
                        <th scope="col" class="px-4 py-3.5">Name</th>
                        <th scope="col" class="px-4 py-3.5">Status</th>
                        <th scope="col" class="px-4 py-3.5">OS</th>
                        <th scope="col" class="px-4 py-3.5">Provider</th>
                        <th scope="col" class="px-4 py-3.5">Region</th>
                        <th scope="col" class="px-4 py-3.5">CPU</th>
                        <th scope="col" class="px-4 py-3.5">RAM</th>
                        <th scope="col" class="px-4 py-3.5">Storage</th>
                        <th scope="col" class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-borderline">
                    @foreach ($resources as $resource)
                        <tr class="transition hover:bg-base1/50">
                            <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-ink-muted">
                                #{{ $resource->id }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-ink">
                                <a href="{{ route('resources.show', $resource->id) }}"
                                    class="transition hover:text-accent">
                                    {{ $resource->name }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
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
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-ink">{{ $resource->os }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 uppercase text-ink-muted">
                                {{ $resource->provider }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-ink-muted">
                                {{ $resource->region }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-ink">
                                {{ $resource->cpu_cores }} cores
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-ink">
                                {{ $resource->memory_mb }} MB
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-ink">
                                {{ $resource->storage_gb }} GB
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('resources.show', $resource->id) }}"
                                        class="rounded-lg border border-borderline bg-base1 px-2.5 py-1 text-xs font-medium text-ink transition hover:border-accent/50 hover:text-accent">
                                        View
                                    </a>
                                    <a href="{{ route('resources.edit', $resource->id) }}"
                                        class="rounded-lg border border-borderline bg-base1 px-2.5 py-1 text-xs font-medium text-ink transition hover:border-accent/50 hover:text-accent">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                                        onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-lg border border-rose-500/40 bg-rose-950/40 px-2.5 py-1 text-xs font-medium text-rose-300 transition hover:bg-rose-900/50">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-app-layout>
