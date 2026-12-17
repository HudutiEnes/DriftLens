@php
    use Illuminate\Support\Facades\Route;

    $user = Auth::user();

    // No roles yet. Replace this with your real check (e.g. $user->role === 'admin') once Users exist.
    $isAdmin = false;

    // Each entry lists the named route it needs. Items whose route isn't registered are hidden.
    $definitions = [
        'dashboard' => [
            'label' => __('Dashboard'),
            'route' => 'dashboard',
            'match' => 'dashboard',
            'icon' =>
                '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        ],
        'resources' => [
            'label' => __('Resources'),
            'route' => 'resources.index',
            'match' => 'resources.*',
            'icon' =>
                '<rect x="3" y="4" width="18" height="6" rx="1.5"/><rect x="3" y="14" width="18" height="6" rx="1.5"/>',
        ],
        'metrics' => [
            'label' => __('Metrics'),
            'route' => 'metrics.index',
            'match' => 'metrics.*',
            'icon' => '<path d="M3 17l5-5 4 4 8-9"/>',
        ],
        'alerts' => [
            'label' => __('Alerts'),
            'route' => 'alerts.index',
            'match' => 'alerts.*',
            'icon' => '<path d="M12 3.5l9.5 16.5h-19z"/><path d="M12 10v4.5M12 17.5h.01"/>',
        ],
        'users' => [
            'label' => __('Users'),
            'route' => 'users.index',
            'match' => 'users.*',
            'admin' => true,
            'icon' =>
                '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.3-5 6.5-5s5.7 1.5 6.5 5"/><path d="M16 4.5a3.5 3.5 0 010 7M18 15c1.8.7 2.9 2.4 3.3 5"/>',
        ],
        'profile' => [
            'label' => __('Profile'),
            'route' => 'profile.edit',
            'match' => 'profile.*',
            'icon' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        ],
    ];

    // Keep only items whose route exists and that the user may see, in spec order.
    $visible = [];
    foreach ($definitions as $key => $def) {
        if (!Route::has($def['route'])) {
            continue;
        }
        if (!empty($def['admin']) && !$isAdmin) {
            continue;
        }
        $def['href'] = route($def['route']);
        $visible[$key] = $def;
    }

    // Bottom bar: first four primary items. Everything else goes in the More sheet.
    $primaryKeys = ['dashboard', 'resources', 'metrics', 'alerts'];
    $primary = array_values(array_intersect_key($visible, array_flip($primaryKeys)));
    $sheetItems = array_values(array_diff_key($visible, array_flip($primaryKeys)));
    $sidebarItems = array_values(array_diff_key($visible, ['profile' => true]));
    $profileItem = $visible['profile'] ?? null;
    $adminItem = $visible['users'] ?? null;

    $moreActive = collect($sheetItems)->contains(fn($i) => request()->routeIs($i['match']));
@endphp

<div x-data="{ more: false }" class="contents" @keydown.escape.window="more = false">

    {{-- Desktop sidebar --}}
    <aside class="sticky top-0 hidden h-screen w-60 shrink-0 flex-col border-r border-borderline bg-base2 lg:flex">
        <div class="flex h-16 items-center gap-2.5 border-b border-borderline px-5">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2.5 rounded-lg focus-visible:outline-accent-400">
                <x-application-logo class="h-8 w-8 fill-current text-accent" />
                <span class="font-semibold tracking-tight text-ink">DriftLens</span>
            </a>
        </div>

        <nav aria-label="{{ __('Primary') }}" class="flex-1 space-y-1 overflow-y-auto p-3">
            @foreach ($sidebarItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition focus-visible:outline-accent-400
                          {{ $active ? 'bg-raised text-ink' : 'text-ink-muted hover:bg-raised/60 hover:text-ink' }}">
                    <svg class="h-5 w-5 shrink-0 {{ $active ? 'text-accent' : '' }}" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        {!! $item['icon'] !!}
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- User menu --}}
        <div class="border-t border-borderline p-3" x-data="{ menu: false }" @click.outside="menu = false"
            @keydown.escape.window="menu = false">
            <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()"
                class="flex w-full items-center gap-3 rounded-lg p-2 text-left transition hover:bg-raised focus-visible:outline-accent-400">
                <span
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent/20 text-sm font-semibold text-accent"
                    aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium text-ink">{{ $user->name }}</span>
                    <span class="block truncate text-xs text-ink-muted">{{ $user->email }}</span>
                </span>
            </button>

            <div x-show="menu" x-cloak x-transition.opacity.duration.150ms class="mt-2 space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="block rounded-lg px-3 py-2 text-sm text-ink-muted transition hover:bg-raised hover:text-ink focus-visible:outline-accent-400">
                    {{ __('Profile') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full rounded-lg px-3 py-2 text-left text-sm text-ink-muted transition hover:bg-raised hover:text-ink focus-visible:outline-accent-400">
                        {{ __('Log out') }}
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile bottom tab bar --}}
    <nav aria-label="{{ __('Primary') }}"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-borderline bg-base2/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden">
        <ul class="grid grid-cols-5">
            @foreach ($primary as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <li>
                    <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                        class="flex flex-col items-center gap-1 px-1 py-2.5 text-[11px] font-medium transition focus-visible:outline-accent-400
                              {{ $active ? 'text-accent' : 'text-ink-muted' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">{!! $item['icon'] !!}</svg>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
            <li>
                <button type="button" @click="more = true" :aria-expanded="more.toString()"
                    class="flex w-full flex-col items-center gap-1 px-1 py-2.5 text-[11px] font-medium transition focus-visible:outline-accent-400
                               {{ $moreActive ? 'text-accent' : 'text-ink-muted' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="5" cy="12" r="1.6" fill="currentColor" />
                        <circle cx="12" cy="12" r="1.6" fill="currentColor" />
                        <circle cx="19" cy="12" r="1.6" fill="currentColor" />
                    </svg>
                    <span>{{ __('More') }}</span>
                </button>
            </li>
        </ul>
    </nav>

    {{-- Mobile "More" sheet --}}
    <div x-show="more" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true"
        aria-label="{{ __('More') }}">
        <div class="absolute inset-0 bg-black/60" @click="more = false" x-transition.opacity.duration.200ms></div>

        <div class="absolute inset-x-0 bottom-0 rounded-t-2xl border-t border-borderline bg-base2 p-4 pb-[calc(1rem+env(safe-area-inset-bottom))]"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
            <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-field" aria-hidden="true"></div>

            <div class="mb-4 flex items-center gap-3 px-2">
                <span
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-accent/20 text-sm font-semibold text-accent"
                    aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <div class="truncate text-sm font-medium text-ink">{{ $user->name }}</div>
                    <div class="truncate text-xs text-ink-muted">{{ $user->email }}</div>
                </div>
            </div>
            <ul class="space-y-1">
                @foreach ($sheetItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <li>
                        <a href="{{ $item['href'] }}" @if ($active) aria-current="page" @endif
                            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium {{ $active ? 'bg-raised text-ink' : 'text-ink-muted hover:bg-raised hover:text-ink' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">{!! $item['icon'] !!}</svg>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-medium text-danger transition hover:bg-danger-surface">
                            {{ __('Log out') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
