<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;

class ImageService
{
    // Example: images/uploads/abc.jpg -> images/uploads/opt/abc-768.webp ...
    public static function variants(?string $path, array $widths): void
    {
        if (! $path) {
            return;
        }

        $full = public_path($path);
        if (! is_file($full)) {
            return;
        }

        ini_set('memory_limit', '1024M');
        $info = pathinfo($path);
        $dir = public_path($info['dirname'] . '/opt');
        File::ensureDirectoryExists($dir);
        $manager = ImageManager::gd();

        foreach ($widths as $w) {
            $out = "{$dir}/{$info['filename']}-{$w}.webp";
            if (is_file($out)) {
                continue;
            }
            try {
                $manager->read($full)->scaleDown(width: $w)->toWebp(quality: 80)->save($out);
            } catch (\Throwable $e) {
                report($e);
                return;
            }
        }
    }
}
