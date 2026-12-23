@php
    use App\Models\Setting;

    $songs = collect(json_decode((string) Setting::get('music_playlist'), true) ?: [])
        ->filter(fn ($song) => ! empty($song['file']) && file_exists(public_path($song['file'])))
        ->map(fn ($song) => [
            'src' => asset($song['file']),
            'title' => ($song['title'] ?? null) ?: 'Kebah music',
        ])
        ->values();

    $enabled = Setting::get('music_enabled', '1');
    $shuffle = Setting::get('music_shuffle', '1');
    $volume = max(5, min(100, (int) Setting::get('music_volume', 35)));
@endphp

@if ($songs->isNotEmpty() && $enabled)
    <audio id="bg-music" preload="none"
        data-volume="{{ $volume / 100 }}"
        data-shuffle="{{ $shuffle ? 1 : 0 }}"
        data-playlist="{{ json_encode($songs) }}"></audio>

    <div class="music-dock">
        <button type="button" class="music-btn" data-music-toggle aria-label="Play music" aria-pressed="false">
            <span class="music-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span class="music-off" aria-hidden="true">🎵</span>
        </button>

        @if ($songs->count() > 1)
            <button type="button" class="music-next" data-music-next aria-label="Next song">⏭</button>
        @endif
    </div>
@endif
