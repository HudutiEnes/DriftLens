<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResourceRequest;
use App\Models\Resource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->user()->resources();

        $stats = [
            'total' => (clone $query)->count(),
            'running' => (clone $query)->where('status', 'running')->count(),
            'vcpus' => (clone $query)->sum('cpu_cores'),
            'storage' => (clone $query)->sum('storage_gb'),
        ];

        $resources = $query
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('provider'), fn ($q) => $q->where('provider', $request->string('provider')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('resources.index', [
            'resources' => $resources,
            'stats' => $stats,
            'hasFilters' => $request->hasAny(['search', 'provider', 'type', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('resources.create');
    }

    public function store(ResourceRequest $request): RedirectResponse
    {
        $request->user()->resources()->create($request->validated());

        return redirect()->route('resources.index')
            ->with('success', 'Resource created successfully.');
    }

    public function show(Request $request, Resource $resource): View
    {
        $this->authorizeOwner($request, $resource);

        return view('resources.show', compact('resource'));
    }

    public function edit(Request $request, Resource $resource): View
    {
        $this->authorizeOwner($request, $resource);

        return view('resources.edit', compact('resource'));
    }

    public function update(ResourceRequest $request, Resource $resource): RedirectResponse
    {
        $this->authorizeOwner($request, $resource);

        $resource->update($request->validated());

        return redirect()->route('resources.index')
            ->with('success', 'Resource updated successfully.');
    }

    public function destroy(Request $request, Resource $resource): RedirectResponse
    {
        $this->authorizeOwner($request, $resource);

        $resource->delete();

        return redirect()->route('resources.index')
            ->with('success', 'Resource deleted successfully.');
    }

    // Returns 404 rather than 403 so other users can't tell that a resource ID exists.
    private function authorizeOwner(Request $request, Resource $resource): void
    {
        abort_unless($resource->user_id === $request->user()->id, 404);
    }
}
