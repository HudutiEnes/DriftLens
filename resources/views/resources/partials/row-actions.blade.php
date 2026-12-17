<a href="{{ route('resources.show', $resource) }}" class="dl-btn-ghost px-2.5 py-1 text-xs">
    View<span class="sr-only"> {{ $resource->name }}</span>
</a>
<a href="{{ route('resources.edit', $resource) }}" class="dl-btn-ghost px-2.5 py-1 text-xs">
    Edit<span class="sr-only"> {{ $resource->name }}</span>
</a>
<form method="POST" action="{{ route('resources.destroy', $resource) }}" x-data
    @submit="if (! confirm({{ Js::from('Delete ' . $resource->name . '? This cannot be undone.') }})) $event.preventDefault()"
    class="inline">
    @csrf
    @method('DELETE')
    <button type="submit"
        class="rounded-lg border border-danger/40 bg-danger-surface px-2.5 py-1 text-xs font-medium text-danger transition hover:border-danger focus-visible:outline-accent-400">
        Delete<span class="sr-only"> {{ $resource->name }}</span>
    </button>
</form>
