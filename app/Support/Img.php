<?php

namespace App\Support;

class Img
{
    // Example: images/food/adana-kebab.jpg -> [480 => url, 960 => url]
    public static function variants(?string $src, array $widths): array
    {
        if (! $src) {
            return [];
        }

        $info = pathinfo($src);
        $out = [];
        foreach ($widths as $w) {
            $path = $info['dirname'] . '/opt/' . $info['filename'] . "-{$w}.webp";
            if (file_exists(public_path($path))) {
                $out[$w] = asset($path);
            }
        }

        return $out;
    }

    public static function best(?string $src, int $width = 960): ?string
    {
        if (! $src) {
            return null;
        }

        return self::variants($src, [$width])[$width] ?? asset($src);
    }
}
