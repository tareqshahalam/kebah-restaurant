<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.gallery', [
            'photos' => GalleryImage::visible()->get(),
        ]);
    }
}
