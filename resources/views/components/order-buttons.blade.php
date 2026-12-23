@php $services = \App\Models\OnlineService::cachedVisible(); @endphp

@if ($services->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'flex flex-wrap gap-4']) }}>
        @foreach ($services as $service)
            <a href="{{ $service->url }}" target="_blank" rel="noopener"
               class="sticker"
               style="background: {{ $service->color }}; color: #fff; --tilt: {{ $loop->odd ? '-3deg' : '2deg' }}">
                <span>Order on</span>
                @if ($service->logo)
                    <img src="{{ asset($service->logo) }}" alt="{{ $service->name }}" class="sticker-logo" loading="lazy">
                @else
                    {{ $service->name }}
                @endif
            </a>
        @endforeach
    </div>
@endif
