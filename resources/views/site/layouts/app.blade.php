<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php($showPreloader = $settings['preloader_enabled'] === '1' && request()->routeIs('home'))
    @include('site.partials.head')
    @if ($showPreloader)
        <link rel="preload" as="image" href="{{ asset('assets/logo-humam-studio.webp') }}" fetchpriority="high">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-900 text-white" id="home">
    @if ($showPreloader)
        @include('site.partials.preloader')
    @endif

    <div class="container mx-auto px-6">
        @include('site.partials.navbar')

        <div class="absolute top-0 left-0 w-full h-full -z-10 " aria-hidden="true">
            <x-site.island name="Aurora" :data="['colorStops' => ['#577870', '#1F97A6', '#127B99'], 'blend' => 0.5, 'amplitude' => 1.0, 'speed' => 0.5]" />
        </div>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        @include('site.partials.footer')
    </div>
</body>
</html>
