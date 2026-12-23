@props(['item', 'category' => null, 'feature' => false])

@php
    $final = $item->finalPrice();
    $pct = $item->discountPercent();
    $offer = $pct ? $item->currentOffer() : null;
    $services = \App\Models\OnlineService::cachedVisible();
    $data = [
        'name' => $item->name,
        'cat' => $category ?? $item->category?->name,
        'portion' => $item->portion,
        'desc' => $item->description,
        'price' => $item->price,
        'final' => $final,
        'badge' => $offer ? $offer->badge_text . ' -' . $pct . '%' : null,
        'img' => \App\Support\Img::best($item->image, 960),
    ];
@endphp

<article class="food-card {{ $feature ? 'food-card--feature' : '' }}">
    <button type="button" class="food-card-open" data-item="{{ json_encode($data) }}"
            aria-haspopup="dialog" aria-label="View details of {{ $item->name }}">
        <span class="food-card-media">
            @if ($item->image)
                <x-img :src="$item->image" :alt="$item->name" :widths="[480, 960]"
                       sizes="{{ $feature ? '320px' : '(min-width: 1024px) 25vw, (min-width: 768px) 33vw, 50vw' }}" />
            @else
                <img src="/images/logo-icon.png" alt="" class="food-card-placeholder" loading="lazy">
            @endif

            @if ($offer)
                <span class="badge">{{ $offer->badge_text }} -{{ $pct }}%</span>
            @endif
        </span>

        <span class="food-card-body">
            <span class="food-card-name">{{ $item->name }}</span>
            @if ($item->portion)
                <span class="food-card-portion">{{ $item->portion }}</span>
            @endif
            <span class="food-card-price">
                @if ($final < $item->price)
                    <s>৳{{ $item->price }}</s>
                @endif
                <strong>৳{{ $final }}</strong>
            </span>
        </span>
    </button>

    @if ($services->isNotEmpty())
        <div class="food-card-order">
            @foreach ($services as $service)
                <a href="{{ $service->url }}" target="_blank" rel="noopener"
                   class="order-pill" style="background: {{ $service->color }}"
                   aria-label="Order {{ $item->name }} on {{ $service->name }}">
                    @if ($service->logo)
                        <img src="{{ asset($service->logo) }}" alt="{{ $service->name }}" class="order-pill-logo" loading="lazy">
                    @else
                        {{ $service->name }}
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</article>
