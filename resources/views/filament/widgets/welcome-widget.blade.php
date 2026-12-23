@php
    $hour = now('Asia/Dhaka')->hour;
    $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $name = explode(' ', auth()->user()->name)[0];
@endphp

<x-filament-widgets::widget>
    <div class="kb-welcome">
        <div class="kb-welcome-head">
            <span class="kb-wave">👋</span>
            <div>
                <h2>{{ $greet }}, {{ $name }}!</h2>
                <p>What would you like to do today?</p>
            </div>
        </div>

        <div class="kb-tiles">
            <a href="{{ \App\Filament\Resources\MenuItemResource::getUrl() }}" class="kb-tile">
                <span class="kb-tile-icon">🍢</span>
                <strong>Change prices</strong>
                <small>Food items, photos, prices</small>
            </a>

            <a href="{{ \App\Filament\Resources\FestivalResource::getUrl() }}" class="kb-tile">
                <span class="kb-tile-icon">🎉</span>
                <strong>Add offer / wish</strong>
                <small>Eid, Boishakh, New Year</small>
            </a>

            <a href="{{ \App\Filament\Pages\SiteSettings::getUrl() }}?tab=location-contact" class="kb-tile">
                <span class="kb-tile-icon">📍</span>
                <strong>Contact & location</strong>
                <small>Phone, WhatsApp, address</small>
            </a>

            <a href="{{ \App\Filament\Resources\MarqueeMessageResource::getUrl() }}" class="kb-tile">
                <span class="kb-tile-icon">📣</span>
                <strong>Strip messages</strong>
                <small>Red strip at the top</small>
            </a>

            <a href="{{ \App\Filament\Pages\SiteSettings::getUrl() }}" class="kb-tile">
                <span class="kb-tile-icon">⚙️</span>
                <strong>Site settings</strong>
                <small>Hero, about, mission</small>
            </a>

            <a href="{{ url('/') }}" target="_blank" class="kb-tile">
                <span class="kb-tile-icon">🌐</span>
                <strong>View website</strong>
                <small>See it like a customer</small>
            </a>
        </div>

        <p class="kb-tip">💡 Tip: Every change you save shows on the website right away.</p>
    </div>
</x-filament-widgets::widget>
