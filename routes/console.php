<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('kebah:images', function () {
    ini_set('memory_limit', '1024M');
    $manager = \Intervention\Image\ImageManager::gd();

    $jobs = [
        'images/food' => [480, 960],
        'images/gallery' => [640, 1280],
        'images' => [768, 1280, 1920],   // hero and about images
    ];

    foreach ($jobs as $dir => $widths) {
        $path = public_path($dir);
        if (! \Illuminate\Support\Facades\File::isDirectory($path)) {
            continue;
        }

        foreach (\Illuminate\Support\Facades\File::files($path) as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                continue;
            }
            if ($dir === 'images' && ! preg_match('/^(hero|about)/', $file->getFilename())) {
                continue;
            }

            \Illuminate\Support\Facades\File::ensureDirectoryExists("$path/opt");

            foreach ($widths as $w) {
                $out = "$path/opt/" . $file->getFilenameWithoutExtension() . "-$w.webp";
                if (file_exists($out)) {
                    continue;
                }
                try {
                    $manager->read($file->getPathname())->scaleDown(width: $w)->toWebp(quality: 80)->save($out);
                } catch (\Throwable $e) {
                    $this->error("✘ {$dir}/" . $file->getFilename() . ' - not a valid image, please replace it');
                    continue 2;
                }
            }

            $this->info("✔ {$dir}/" . $file->getFilename());
        }
    }

    $this->info('Done!');
})->purpose('Create small WebP copies of the site images');

Artisan::command('kebah:import-gallery', function () {
    $dir = public_path('images/gallery');
    if (! \Illuminate\Support\Facades\File::isDirectory($dir)) {
        \Illuminate\Support\Facades\File::ensureDirectoryExists($dir);
        $this->info('Gallery folder created. No old photos to import, upload new ones from the admin.');

        return;
    }
    $files = \Illuminate\Support\Facades\File::files($dir);
    $sort = (int) \App\Models\GalleryImage::max('sort');
    $added = 0;

    foreach ($files as $file) {
        if (! in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'])) {
            continue;
        }

        $path = 'images/gallery/'.$file->getFilename();
        if (\App\Models\GalleryImage::where('image', $path)->exists()) {
            continue;
        }

        \App\Models\GalleryImage::create(['image' => $path, 'sort' => ++$sort]);
        $added++;
    }

    $this->info("✔ {$added} photos added to the gallery.");
})->purpose('Add photos from public/images/gallery to the admin gallery');
