@extends('layouts.app')

@php
    $set = fn ($key, $default = null) => \App\Models\Setting::get($key, $default);
    $lines = array_values(array_filter(array_map('trim', explode('|', (string) $set('hero_title', 'KEBAH.')))));
    $phone = $set('phone');
    $whatsapp = preg_replace('/\D/', '', (string) $set('whatsapp'));
    $addressLines = array_values(array_filter(array_map('trim', explode('|', (string) $set('address')))));
    $mapUrl = $set('map_url') ?: ($addressLines
        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode(implode(', ', $addressLines))
        : null);
    $findImage = fn ($name) => collect(['jpg', 'jpeg', 'png', 'webp'])
        ->map(fn ($ext) => "images/{$name}.{$ext}")
        ->first(fn ($p) => file_exists(public_path($p)));
    $heroImg = $set('hero_image') ?: $findImage('hero');
    $aboutImg = $set('about_image') ?: $findImage('about-1');
    $sparkSvg = '<svg viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="9" stroke-linecap="round"><path d="M50 8v32M16 26l22 22M84 26 62 48"/></svg>';
@endphp

@section('content')

    {{-- ================= Hero ================= --}}
    <section id="top" class="hero">
        <div class="hero-bg" aria-hidden="true">
            @if ($heroImg)
                <x-img :src="$heroImg" alt="" :widths="[768, 1280, 1920]" sizes="100vw" :eager="true" />
            @endif
        </div>

        <div class="relative">
            <span class="spark spark-tl" aria-hidden="true"><span class="pop" style="--d: .75s">{!! $sparkSvg !!}</span></span>
            <span class="spark spark-tr" aria-hidden="true"><span class="pop" style="--d: .85s">{!! $sparkSvg !!}</span></span>
            <span class="spark spark-bl" aria-hidden="true"><span class="pop" style="--d: .95s">{!! $sparkSvg !!}</span></span>
            <span class="spark spark-br" aria-hidden="true"><span class="pop" style="--d: 1.05s">{!! $sparkSvg !!}</span></span>

            <h1 class="hero-title h-display">
                @foreach ($lines as $i => $line)
                    <span class="hero-line"><span style="--i: {{ $i }}">{{ $line }}</span></span>
                @endforeach
            </h1>

            <p class="hero-sub pop" style="--d: .6s">{{ $set('tagline') }}</p>

            <div class="mt-9 flex flex-col items-center gap-6">
                <span class="pop" style="--d: .8s">
                    <a href="#menu" class="sticker text-lg" style="--tilt: -4deg">{{ $set('hero_button', 'SEE THE MENU') }}</a>
                </span>
                <span class="pop" style="--d: .95s">
                    <x-order-buttons class="justify-center" />
                </span>
            </div>
        </div>

        <a href="#signature" class="scroll-hint" aria-label="Scroll down">↓</a>
    </section>

    {{-- ================= Festival Offer (if active) ================= --}}
    @if ($festival)
        <section id="offers" class="pt-16">
            <div class="mx-auto max-w-7xl px-5 md:px-10">
                <div data-reveal>
                    @if ($festival->banner)
                        <x-img :src="$festival->banner" :alt="$festival->title" :widths="[768, 1280]"
                               sizes="(min-width: 1280px) 1200px, 100vw" class="offer-banner" />
                    @endif
                    <div class="offer-card">
                        <span class="tag">{{ $festival->badge_text }}</span>
                        <h2 class="mt-3 font-script text-[clamp(3rem,10vw,6rem)] leading-none">{{ $festival->title }}</h2>
                        @if ($festival->greeting)
                            <p class="mx-auto mt-3 max-w-xl text-lg font-semibold">{{ $festival->greeting }}</p>
                        @endif
                        <p class="mt-3 text-sm font-bold uppercase tracking-widest">
                            Offer ends {{ $festival->ends_at->format('d M, h:i A') }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($festival->items->isNotEmpty())
                <div class="relative mx-auto mt-8 max-w-7xl" data-scroller>
                    <div class="track md:px-10" data-track>
                        @foreach ($festival->items as $item)
                            <x-food-card :item="$item" />
                        @endforeach
                    </div>
                    <button type="button" class="arrow arrow-prev" data-dir="-1" aria-label="Previous">←</button>
                    <button type="button" class="arrow arrow-next" data-dir="1" aria-label="Next">→</button>
                </div>
            @endif
        </section>
    @endif

    {{-- ================= Signature Slider ================= --}}
    @if ($featured->isNotEmpty())
        <section id="signature" class="py-20 md:py-28">
            <div class="mx-auto grid max-w-[1400px] gap-8 lg:grid-cols-[minmax(300px,30%)_1fr] lg:items-stretch" data-scroller>
                <div class="mx-5 lg:ml-10 lg:mr-0" data-reveal>
                    <div class="signature-panel h-full">
                        <p class="font-script text-3xl">Our favourites</p>
                        <h2 class="h-display mt-2 text-[clamp(3rem,11vw,5rem)] lg:text-[clamp(2.6rem,3.8vw,4.3rem)]">Signature<br>from the<br>grill</h2>
                        <div class="mt-8">
                            <a href="#menu" class="sticker" style="--tilt: 3deg; background: #0b0b0b; color: #fff3e0">See full menu</a>
                        </div>
                    </div>
                </div>

                <div class="relative min-w-0" data-reveal style="--d: 120ms">
                    <div class="track lg:pl-0" data-track>
                        @foreach ($featured as $item)
                            <x-food-card :item="$item" :feature="true" />
                        @endforeach
                    </div>
                    <button type="button" class="arrow arrow-prev" data-dir="-1" aria-label="Previous">←</button>
                    <button type="button" class="arrow arrow-next" data-dir="1" aria-label="Next">→</button>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= Full Menu ================= --}}
    <section id="menu" class="pb-10 pt-10">
        <div class="mx-auto max-w-7xl px-5 md:px-10">
            <p class="font-script text-3xl text-gold" data-reveal>Hungry?</p>
            <h2 class="h-display text-[clamp(3.5rem,12vw,9rem)]" data-reveal style="--d: 80ms">
                Fresh off<br><span class="text-fire">the grill</span>
            </h2>
        </div>

        <nav class="chips mt-8" aria-label="Menu categories">
            <div class="chip-row mx-auto max-w-7xl md:px-10" data-chipbar>
                @foreach ($categories as $cat)
                    @continue($cat->items->isEmpty())
                    <a href="#cat-{{ $cat->slug }}" class="chip" data-chip>{{ $cat->name }}</a>
                @endforeach
            </div>
        </nav>

        <div class="mx-auto max-w-7xl px-5 md:px-10">
            @foreach ($categories as $cat)
                @continue($cat->items->isEmpty())
                <div id="cat-{{ $cat->slug }}" class="menu-cat pt-14">
                    <h3 class="cat-banner" data-reveal>{{ $cat->name }}</h3>
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($cat->items as $item)
                            <div data-reveal style="--d: {{ ($loop->index % 4) * 70 }}ms">
                                <x-food-card :item="$item" :category="$cat->name" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= About ================= --}}
    <section id="about" class="py-20 md:py-28">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 md:px-10 lg:grid-cols-2 lg:items-start">
            <div>
                @php
                    $aboutLines = array_values(array_filter(array_map('trim',
                        explode('|', (string) $set('about_title', 'Born from|charcoal|& fire.')))));
                @endphp
                <h2 class="h-display text-[clamp(3rem,9vw,6.5rem)]" data-reveal>
                    @foreach ($aboutLines as $i => $line)
                        <span class="{{ $i === 1 ? 'text-gold' : '' }}">{{ $line }}</span>@if (! $loop->last)<br>@endif
                    @endforeach
                </h2>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-cream/80" data-reveal style="--d: 100ms">
                    {{ $set('about_text') }}
                </p>
                @if ($set('mission') || $set('vision'))
                    <div class="mv-list" data-reveal style="--d: 140ms">
                        @foreach (['mission' => ['🎯', 'Our mission'], 'vision' => ['🔭', 'Our vision']] as $key => [$icon, $label])
                            @if ($set($key))
                                <div class="mv-item">
                                    <span class="mv-icon" aria-hidden="true">{{ $icon }}</span>
                                    <div>
                                        <h3 class="mv-label">{{ $label }}</h3>
                                        <p>{{ $set($key) }}</p>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="mt-9" data-reveal style="--d: 180ms">
                    <a href="#contact" class="sticker" style="--tilt: 2deg">Visit us</a>
                </div>
            </div>

            <div class="about-photo px-2" data-reveal style="--d: 120ms">
                @if ($aboutImg)
                    <x-img :src="$aboutImg" alt="Inside Kebah" :widths="[768, 1280]" sizes="(min-width: 1024px) 50vw, 100vw" />
                @else
                    <img src="/images/og-image.jpg" alt="Kebah" loading="lazy" width="1200" height="630">
                @endif
            </div>
        </div>
    </section>

    <x-item-sheet />
@endsection
