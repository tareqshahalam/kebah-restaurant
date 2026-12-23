@php
    $s = fn ($key, $default = null) => \App\Models\Setting::get($key, $default);
    $phone = $s('phone');
    $whatsapp = preg_replace('/\D/', '', (string) $s('whatsapp'));
    $address = implode(', ', array_filter(array_map('trim', explode('|', (string) $s('address')))));
    $mapUrl = $s('map_url') ?: ($address
        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address)
        : null);
@endphp

<footer id="contact" class="mt-24 scroll-mt-10">
    <x-flame-divider />

    <div class="bg-fire text-ink">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 py-14 md:grid-cols-3 md:px-10">
            <div data-reveal>
                <span class="logo-pill">
                    <img src="/images/logo.png" alt="Kebah" width="175" height="80" loading="lazy" class="h-14 w-auto">
                </span>
                <p class="mt-4 text-lg font-semibold leading-snug">{{ $s('tagline') }}</p>
            </div>

            <div data-reveal style="--d: 100ms">
                <h3 class="h-display flex items-center gap-4 text-4xl">
                    Visit us
                    @if ($mapUrl)
                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="globe-btn"
                           aria-label="Open Kebah location in Google Maps" title="Open in Google Maps">
                            <span aria-hidden="true">🌍</span>
                        </a>
                    @endif
                </h3>
                @if ($s('address'))
                    <p class="mt-4 font-medium leading-relaxed">
                        @foreach (array_filter(array_map('trim', explode('|', $s('address')))) as $line)
                            @if ($loop->first)<strong class="block text-lg">{{ $line }}</strong>@else{{ $line }}<br>@endif
                        @endforeach
                    </p>
                @endif
                <p class="mt-2 font-medium">{{ $s('opening_hours') }}</p>
            </div>

            <div data-reveal style="--d: 200ms">
                <h3 class="h-display text-4xl">Get in touch</h3>
                <div class="mt-4 space-y-2 font-medium">
                    @if ($phone)
                        <a href="tel:{{ $phone }}" class="block underline-offset-4 hover:underline">📞 {{ $phone }}</a>
                    @endif
                    @if ($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="block underline-offset-4 hover:underline">💬 WhatsApp</a>
                    @endif
                </div>
                <x-order-buttons class="mt-6" />
            </div>
        </div>
    </div>

    <div class="bg-ink px-6 py-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] text-center text-sm text-cream/70">
        © {{ date('Y') }} {{ $s('site_name', 'Kebah') }}. All rights reserved.
    </div>
</footer>
