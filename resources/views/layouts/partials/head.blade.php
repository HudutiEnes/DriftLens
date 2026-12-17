<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="dark">

<title>{{ isset($title) ? $title . ' · ' : '' }}{{ config('app.name', 'DriftLens') }}</title>

<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="stylesheet"
    href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|jetbrains-mono:400,500&display=swap">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

@vite(['resources/css/app.css', 'resources/js/app.js'])
