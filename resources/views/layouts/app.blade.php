<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('layouts.partials.head')
</head>

<body class="min-h-screen bg-base1 font-sans text-ink antialiased">
    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded-lg focus:bg-accent focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-base1">
        {{ __('Skip to content') }}
    </a>

    <div class="min-h-screen lg:flex">
        @include('layouts.navigation')

        <div class="flex min-w-0 flex-1 flex-col">
            @isset($header)
                <header class="border-b border-borderline bg-base2/90 backdrop-blur">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main id="main" tabindex="-1"
                class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 pb-28 sm:px-6 lg:px-8 lg:pb-10">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
