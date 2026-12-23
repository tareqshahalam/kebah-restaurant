@php
    // Generate flame shapes (varying height per flame)
    $make = function (array $heights, int $count) {
        $w = 1440;
        $step = $w / $count;
        $d = 'M0 120 L0 95';
        for ($i = 0; $i < $count; $i++) {
            $x = $i * $step;
            $h = $heights[$i % count($heights)];
            $d .= sprintf(' C%.1f 95 %.1f %.1f %.1f %.1f', $x + $step * .25, $x + $step * .35, $h + 30, $x + $step * .5, $h);
            $d .= sprintf(' C%.1f %.1f %.1f 95 %.1f 95', $x + $step * .62, $h + 35, $x + $step * .78, $x + $step);
        }
        return $d . " L{$w} 120 Z";
    };
    $back = $make([5, 30, 15, 0, 25, 10, 35, 20], 14);
    $front = $make([35, 55, 25, 60, 40, 30, 50, 45], 18);
@endphp

<div class="flames -mb-px" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" class="block h-16 w-full md:h-28">
        <path class="back" d="{{ $back }}" fill="#f7841f" />
        <path class="front" d="{{ $front }}" fill="#e2231a" />
    </svg>
</div>
