@auth
<nav class="kb-bottom-nav">
    <a href="{{ filament()->getUrl() }}"
       class="{{ request()->url() === filament()->getUrl() ? 'is-active' : '' }}">
        <span>🏠</span><small>Home</small>
    </a>

    <a href="{{ url('/') }}" target="_blank">
        <span>🌐</span><small>Website</small>
    </a>

    <a href="{{ filament()->getProfileUrl() }}"
       class="{{ request()->url() === filament()->getProfileUrl() ? 'is-active' : '' }}">
        <span>👤</span><small>Profile</small>
    </a>

    <form method="POST" action="{{ filament()->getLogoutUrl() }}">
        @csrf
        <button type="submit"><span>🚪</span><small>Logout</small></button>
    </form>
</nav>
@endauth
