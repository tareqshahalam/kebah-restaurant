@php
    $default = \App\Models\Setting::get('marquee_text', 'KEBAH •');
    $custom = \App\Models\MarqueeMessage::visible()->pluck('text');

    // Longer text scrolls slower so speed stays constant
    $length = mb_strlen($default) + $custom->sum(fn ($t) => mb_strlen($t) + 4);
    $duration = max(18, round($length * 0.46));
@endphp

<div class="marquee" aria-hidden="true">
    <div class="marquee-track" style="animation-duration: {{ $duration }}s">
        @for ($i = 0; $i < 2; $i++)
            <div class="flex shrink-0 items-center">
                @for ($j = 0; $j < 4; $j++)
                    @foreach ($custom as $message)
                        <span class="mq-custom">{{ $message }}</span>
                    @endforeach
                    <span>&nbsp;{{ $default }}&nbsp;</span>
                @endfor
            </div>
        @endfor
    </div>
</div>
