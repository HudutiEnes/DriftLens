<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.partials.head')
</head>

<body class="min-h-screen bg-base1 font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Brand panel (desktop only) --}}
        <aside
            class="relative hidden overflow-hidden border-r border-borderline bg-base2 lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="dl-grid-bg absolute inset-0 opacity-70" aria-hidden="true"></div>

            <a href="{{ url('/') }}"
                class="relative flex items-center gap-3 self-start rounded-lg focus-visible:outline-accent-400">
                <x-application-logo class="h-10 w-10 fill-current text-accent" />
                <span class="text-lg font-semibold tracking-tight">DriftLens</span>
            </a>

            <div class="relative max-w-md">
                <h2 class="text-3xl font-semibold tracking-tight text-ink">
                    See when your servers stop matching their baseline.
                </h2>
                <p class="mt-4 text-ink-muted">
                    Track configuration drift across your Linux machines and VMs, and act on alerts before they become
                    incidents.
                </p>
            </div>
        </aside>

        {{-- Form area --}}
        <main class="flex flex-col items-center justify-center px-4 py-10 sm:px-6">
            <a href="{{ url('/') }}" class="mb-8 rounded-lg focus-visible:outline-accent-400 lg:hidden">
                <x-application-logo class="h-16 w-16 fill-current text-accent" />
            </a>

            <div class="dl-panel w-full max-w-md p-6 sm:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
