@php
    $home = url('/');
    $links = [
        'Menu' => "$home#menu",
        'Signature' => "$home#signature",
        'About' => "$home#about",
        'Gallery' => route('gallery'),
        'Contact' => "$home#contact",
    ];
    // All active menu items for search (cached 5 minutes)
    $searchItems = \Illuminate\Support\Facades\Cache::remember('search_items', 300, fn () =>
        \App\Models\MenuItem::active()
            ->whereHas('category', fn ($c) => $c->where('is_active', true))
            ->with(['category', 'festivals'])
            ->get()
            ->map(fn ($item) => $item->cardData() + ['featured' => $item->is_featured])
            ->values()
            ->all()
    );
@endphp

<header class="site-header" data-header>
    <div class="mx-auto flex max-w-[1400px] items-center justify-between gap-4">
        <a href="{{ $home }}#top" aria-label="Kebah - back to top">
            <img src="/images/logo.png" alt="Kebah" width="1745" height="796" class="site-logo">
        </a>

        <nav class="hidden items-center gap-1 rounded-full bg-ink/80 p-1.5 ring-1 ring-gold/30 lg:flex" aria-label="Main">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="nav-link {{ $label === 'Gallery' && request()->routeIs('gallery') ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" class="search-btn" data-search-open
                    aria-label="Search food" aria-expanded="false" aria-controls="search-panel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                </svg>
            </button>

            <button type="button" class="burger lg:hidden" data-menu-open
                    aria-label="Open menu" aria-expanded="false" aria-controls="mnav">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

{{-- Full-screen mobile menu --}}
<div id="mnav" class="mnav lg:hidden" aria-hidden="true" inert>
    <button type="button" class="mnav-close" data-menu-close aria-label="Close menu">✕</button>

    <nav class="flex flex-col gap-1" aria-label="Mobile">
        @foreach ($links as $label => $href)
            <a href="{{ $href }}" class="mnav-link h-display" style="--i: {{ $loop->index }}">{{ $label }}</a>
        @endforeach
    </nav>

    <x-order-buttons class="mt-10" />
</div>

{{-- Search box --}}
<div id="search-panel" class="search" data-endpoint="{{ route('search') }}" aria-hidden="true" inert>
    <div class="search-box" role="dialog" aria-label="Search food">
        <form class="search-form" role="search" onsubmit="return false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
            </svg>
            <input type="search" placeholder="Search food... e.g. kebab, prawn" autocomplete="off"
                   enterkeyhint="search" aria-label="Search food" data-search-input>
            <button type="button" class="search-close" data-search-close aria-label="Close search">✕</button>
        </form>

        <div class="search-hint" data-search-hint>
            <span>Try:</span>
            @foreach (['Kebab', 'BBQ', 'Prawn', 'Crab', 'Tandoori', 'Fry'] as $term)
                <button type="button" class="chip" data-search-term>{{ $term }}</button>
            @endforeach
        </div>

        <div class="search-results" data-search-results data-lenis-prevent aria-live="polite"></div>
    </div>
</div>

<script type="application/json" id="search-data">@json($searchItems)</script>
