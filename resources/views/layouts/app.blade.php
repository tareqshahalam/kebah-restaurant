@php
    $siteName = \App\Models\Setting::get('site_name', 'Kebah');
    $tagline = \App\Models\Setting::get('tagline', '');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteName . ' | ' . $tagline)</title>
    <meta name="description" content="@yield('description', $siteName . ' - charcoal grilled BBQ, grills and seafood. ' . $tagline)">
    <meta name="theme-color" content="#0b0b0b">

    <link rel="icon" href="/images/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" href="/images/favicon-512.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $siteName . ' | ' . $tagline)">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Poppins:wght@400;500;600;700&family=Yellowtail&display=swap" rel="stylesheet">

    <script>
        (function () {
            var d = document.documentElement, n = navigator, c = n.connection || {};
            d.classList.add('js');
            if ((n.deviceMemory && n.deviceMemory <= 2) ||
                (n.hardwareConcurrency && n.hardwareConcurrency <= 4) ||
                c.saveData || /2g/.test(c.effectiveType || '') ||
                matchMedia('(prefers-reduced-motion: reduce)').matches) {
                d.classList.add('lite');
            }
            // Fallback: reveal site after 5 seconds if intro gets stuck
            setTimeout(function () {
                if (!d.classList.contains('intro-done')) {
                    d.classList.add('intro-done');
                    d.classList.remove('no-scroll');
                }
            }, 5000);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh antialiased">
    @if (request()->routeIs('home'))
        <x-intro />
    @else
        <script>document.documentElement.classList.add('intro-done');</script>
    @endif

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-10 focus:left-4 focus:z-[80] focus:rounded-full focus:bg-gold focus:px-4 focus:py-2 focus:text-ink">Skip to content</a>

    <x-marquee />
    <x-header />

    <main id="main">
        @yield('content')
    </main>

    <x-footer />

    <button type="button" class="to-top" data-to-top aria-label="Back to top">↑</button>
    <x-chat-widget />
    @if (request()->routeIs('home'))
        <x-music-player />
    @endif
</body>
</html>
