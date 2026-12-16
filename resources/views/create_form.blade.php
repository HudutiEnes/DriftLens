<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('resources.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted transition hover:text-accent">
                    ← Back to Resources
                </a>
                <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-ink">
                    {{ __('Create Resource') }}
                </h1>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <div class="rounded-xl border border-borderline bg-base2 p-6 shadow-lg shadow-black/30 sm:p-8">
            <div class="border-b border-borderline pb-4">
                <h2 class="text-base font-semibold text-ink">Resource Provisioning</h2>
                <p class="mt-0.5 text-sm text-ink-muted">Configure compute, location, and state parameters.</p>
            </div>

            <form method="POST" action="{{ route('resources.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" type="text" name="name" :value="old('name')" required
                        placeholder="e.g. prod-eu-central-node-01" class="mt-1.5 block w-full" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4"
                        placeholder="Optional notes, workload tags, or drift monitoring context..."
                        class="mt-1.5 block w-full rounded-lg border border-borderline bg-base1 px-3.5 py-2.5 text-sm text-ink placeholder-ink-muted/70 shadow-sm transition focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <x-input-label for="provider" :value="__('Provider')" />
                        <select id="provider" name="provider"
                            class="mt-1.5 block w-full rounded-lg border border-borderline bg-base1 px-3.5 py-2.5 text-sm text-ink shadow-sm transition focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none">
                            <option value="">Select provider</option>
                            @foreach ($providers ?? ['aws', 'gcp', 'azure', 'ibm', 'oracle'] as $provider)
                                <option value="{{ $provider }}" @selected(old('provider') === $provider)>
                                    {{ strtoupper($provider) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('provider')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="region" :value="__('Region')" />
                        <x-text-input id="region" type="text" name="region" :value="old('region')"
                            placeholder="e.g. eu-central-1" class="mt-1.5 block w-full" />
                        <x-input-error :messages="$errors->get('region')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="os" :value="__('OS')" />
                        <x-text-input id="os" type="text" name="os" :value="old('os')"
                            placeholder="e.g. Ubuntu 24.04 LTS" class="mt-1.5 block w-full" />
                        <x-input-error :messages="$errors->get('os')" class="mt-1.5" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <x-input-label for="cpu_cores" :value="__('CPU Cores')" />
                        <x-text-input id="cpu_cores" type="number" name="cpu_cores" :value="old('cpu_cores')" min="1"
                            step="1" class="mt-1.5 block w-full" />
                        <x-input-error :messages="$errors->get('cpu_cores')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="memory_mb" :value="__('Memory (MB)')" />
                        <x-text-input id="memory_mb" type="number" name="memory_mb" :value="old('memory_mb')" min="128"
                            step="1" class="mt-1.5 block w-full" />
                        <x-input-error :messages="$errors->get('memory_mb')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="storage_gb" :value="__('Storage (GB)')" />
                        <x-text-input id="storage_gb" type="number" name="storage_gb" :value="old('storage_gb')" min="1"
                            step="1" class="mt-1.5 block w-full" />
                        <x-input-error :messages="$errors->get('storage_gb')" class="mt-1.5" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="type" :value="__('Type')" />
                        <select id="type" name="type"
                            class="mt-1.5 block w-full rounded-lg border border-borderline bg-base1 px-3.5 py-2.5 text-sm text-ink shadow-sm transition focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none">
                            <option value="">Select type</option>
                            @foreach ($types ?? ['vm', 'database', 'storage'] as $type)
                                <option value="{{ $type }}" @selected(old('type') === $type)>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status"
                            class="mt-1.5 block w-full rounded-lg border border-borderline bg-base1 px-3.5 py-2.5 text-sm text-ink shadow-sm transition focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none">
                            <option value="">Select status</option>
                            @foreach ($statuses ?? ['running', 'stopped', 'terminated'] as $status)
                                <option value="{{ $status }}" @selected(old('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1.5" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-borderline pt-5">
                    <a href="{{ route('resources.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-borderline bg-base1 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-ink-muted transition hover:border-accent/50 hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-base2">
                        {{ __('Cancel') }}
                    </a>

                    <x-primary-button>
                        {{ __('Create Resource') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
