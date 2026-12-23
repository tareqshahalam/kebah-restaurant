@props(['src', 'alt' => '', 'widths' => [480, 960], 'sizes' => '100vw', 'eager' => false])

@php
    $variants = \App\Support\Img::variants($src, $widths);
    $srcset = collect($variants)->map(fn ($url, $w) => "$url {$w}w")->implode(', ');
    $fallback = $variants ? end($variants) : asset($src);
@endphp

<img src="{{ $fallback }}"
     @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
     alt="{{ $alt }}"
     @if ($eager) fetchpriority="high" loading="eager" @else loading="lazy" @endif
     decoding="async"
     {{ $attributes }}>
