<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Resources') }}</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Compute nodes, regions, operating systems, and capacity across all machines.
                </p>
            </div>

            <a href="{{ route('resources.create') }}" class="dl-btn-accent">
                Create resource
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div role="status"
            class="mb-6 rounded-xl border border-accent/40 bg-accent/10 px-4 py-3 text-sm font-medium text-accent">
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary --}}
    <dl class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ([['Total machines', $stats['total'], 'text-ink'], ['Running', $stats['running'], 'text-success'], ['Total vCPUs', $stats['vcpus'], 'text-ink'], ['Total storage', $stats['storage'] . ' GB', 'text-ink']] as [$label, $value, $tone])
            <div class="dl-panel p-4">
                <dt class="text-xs font-medium uppercase tracking-wider text-ink-muted">{{ $label }}</dt>
                <dd class="dl-num mt-1 text-xl font-semibold {{ $tone }}">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Filters --}}
    <form method="GET" action="{{ route('resources.index') }}" role="search"
        class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        <div class="sm:col-span-2 lg:col-span-2">
            <label for="search" class="dl-label sr-only">Search by name</label>
            <input id="search" name="search" type="search" value="{{ request('search') }}"
                placeholder="Search by name" class="dl-input">
        </div>

        <div>
            <label for="provider" class="dl-label sr-only">Provider</label>
            <select id="provider" name="provider" class="dl-input">
                <option value="">All providers</option>
                @foreach (['aws', 'gcp', 'azure', 'oracle', 'ibm'] as $p)
                    <option value="{{ $p }}" @selected(request('provider') === $p)>{{ strtoupper($p) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="type" class="dl-label sr-only">Type</label>
            <select id="type" name="type" class="dl-input">
                <option value="">All types</option>
                @foreach (['vm', 'database', 'storage'] as $t)
                    <option value="{{ $t }}" @selected(request('type') === $t)>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <label for="status" class="dl-label sr-only">Status</label>
            <select id="status" name="status" class="dl-input">
                <option value="">All statuses</option>
                @foreach (['running', 'stopped', 'terminated'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="dl-btn-ghost shrink-0">Apply</button>
        </div>
    </form>

    @if ($resources->isEmpty())
        @if ($hasFilters)
            <div class="dl-panel mt-6 p-10 text-center">
                <p class="text-base font-medium text-ink">No resources match these filters</p>
                <p class="mt-1 text-sm text-ink-muted">Try a different name or clear the filters.</p>
                <a href="{{ route('resources.index') }}" class="dl-btn-ghost mt-4">Clear filters</a>
            </div>
        @else
            <div class="dl-panel mt-6 p-10 text-center">
                <p class="text-base font-medium text-ink">No resources registered yet</p>
                <p class="mt-1 text-sm text-ink-muted">Add your first machine or cloud resource to start tracking it.
                </p>
                <a href="{{ route('resources.create') }}" class="dl-btn-accent mt-4">Register a resource</a>
            </div>
        @endif
    @else
        {{-- Mobile cards --}}
        <ul class="mt-6 space-y-4 md:hidden">
            @foreach ($resources as $resource)
                <li class="dl-panel p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <span class="dl-num text-xs text-ink-muted">#{{ $resource->id }}</span>
                            <h2 class="truncate text-base font-semibold text-ink">
                                <a href="{{ route('resources.show', $resource) }}"
                                    class="hover:text-accent">{{ $resource->name }}</a>
                            </h2>
                            <p class="text-xs text-ink-muted">
                                {{ strtoupper($resource->provider) }} · {{ $resource->region }} · {{ $resource->os }}
                            </p>
                        </div>
                        <x-status-badge :status="$resource->status" />
                    </div>

                    <dl
                        class="dl-num mt-4 grid grid-cols-3 gap-2 rounded-lg border border-borderline bg-base1 p-3 text-center">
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
                        @include('resources.partials.row-actions', ['resource' => $resource])
                    </div>
                </li>
            @endforeach
        </ul>

        {{-- Desktop table --}}
        <div class="dl-panel mt-6 hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-borderline text-left text-sm">
                <caption class="sr-only">Registered resources</caption>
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
                            <td class="dl-num whitespace-nowrap px-4 py-3.5 text-xs text-ink-muted">
                                #{{ $resource->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-ink">
                                <a href="{{ route('resources.show', $resource) }}"
                                    class="hover:text-accent">{{ $resource->name }}</a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <x-status-badge :status="$resource->status" />
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-ink">{{ $resource->os }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 uppercase text-ink-muted">
                                {{ $resource->provider }}</td>
                            <td class="dl-num whitespace-nowrap px-4 py-3.5 text-xs text-ink-muted">
                                {{ $resource->region }}</td>
                            <td class="dl-num whitespace-nowrap px-4 py-3.5 text-ink">{{ $resource->cpu_cores }} cores
                            </td>
                            <td class="dl-num whitespace-nowrap px-4 py-3.5 text-ink">{{ $resource->memory_mb }} MB
                            </td>
                            <td class="dl-num whitespace-nowrap px-4 py-3.5 text-ink">{{ $resource->storage_gb }} GB
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @include('resources.partials.row-actions', ['resource' => $resource])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $resources->links() }}
        </div>
    @endif
</x-app-layout>
