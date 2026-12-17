@php
    $providers = ['aws' => 'AWS', 'gcp' => 'Google Cloud', 'azure' => 'Azure', 'oracle' => 'Oracle', 'ibm' => 'IBM'];
    $types = ['vm' => 'Virtual machine', 'database' => 'Database', 'storage' => 'Storage'];
    $statuses = ['running' => 'Running', 'stopped' => 'Stopped', 'terminated' => 'Terminated'];
    $selectClass = 'dl-input mt-1.5';
@endphp

<form method="POST" action="{{ $action }}" class="mt-6 space-y-5">
    @csrf
    @method($method)

    <div>
        <label for="name" class="dl-label">Name</label>
        <input id="name" name="name" type="text" required maxlength="255"
            value="{{ old('name', $resource->name) }}"
            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="dl-input mt-1.5">
        @error('name')
            <p id="name-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="dl-label">Description <span class="text-ink-muted/70">(optional)</span></label>
        <textarea id="description" name="description" rows="4" maxlength="1000"
            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
            class="dl-input mt-1.5 resize-y">{{ old('description', $resource->description) }}</textarea>
        @error('description')
            <p id="description-error" class="mt-1.5 text-xs text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div>
            <label for="provider" class="dl-label">Provider</label>
            <select id="provider" name="provider" required class="{{ $selectClass }}">
                @if (!$resource->exists)
                    <option value="" disabled @selected(old('provider', $resource->provider) === null)>Select provider</option>
                @endif
                @foreach ($providers as $value => $label)
                    <option value="{{ $value }}" @selected(old('provider', $resource->provider) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('provider')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="region" class="dl-label">Region</label>
            <input id="region" name="region" type="text" required maxlength="64"
                value="{{ old('region', $resource->region) }}" class="dl-input mt-1.5">
            @error('region')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="os" class="dl-label">Operating system</label>
            <input id="os" name="os" type="text" required maxlength="64"
                value="{{ old('os', $resource->os) }}" class="dl-input mt-1.5">
            @error('os')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div>
            <label for="cpu_cores" class="dl-label">CPU cores</label>
            <input id="cpu_cores" name="cpu_cores" type="number" required min="1" max="128" step="1"
                inputmode="numeric" value="{{ old('cpu_cores', $resource->cpu_cores) }}"
                class="dl-input mt-1.5 dl-num">
            @error('cpu_cores')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="memory_mb" class="dl-label">Memory (MB)</label>
            <input id="memory_mb" name="memory_mb" type="number" required min="1" max="1048576" step="1"
                inputmode="numeric" value="{{ old('memory_mb', $resource->memory_mb) }}"
                class="dl-input mt-1.5 dl-num">
            @error('memory_mb')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="storage_gb" class="dl-label">Storage (GB)</label>
            <input id="storage_gb" name="storage_gb" type="number" required min="1" max="65536"
                step="1" inputmode="numeric" value="{{ old('storage_gb', $resource->storage_gb) }}"
                class="dl-input mt-1.5 dl-num">
            @error('storage_gb')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="type" class="dl-label">Type</label>
            <select id="type" name="type" required class="{{ $selectClass }}">
                @if (!$resource->exists)
                    <option value="" disabled @selected(old('type', $resource->type) === null)>Select type</option>
                @endif
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $resource->type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="dl-label">Status</label>
            <select id="status" name="status" required class="{{ $selectClass }}">
                @if (!$resource->exists)
                    <option value="" disabled @selected(old('status', $resource->status) === null)>Select status</option>
                @endif
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $resource->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-borderline pt-5">
        <a href="{{ $cancelUrl }}" class="dl-btn-ghost">Cancel</a>
        <button type="submit" class="dl-btn-accent">{{ $submitLabel }}</button>
    </div>
</form>
