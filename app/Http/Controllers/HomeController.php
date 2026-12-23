<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Festival;
use App\Models\MenuItem;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::active()
            ->with(['items' => fn ($q) => $q->where('is_active', true), 'items.festivals'])
            ->get();

        $featured = MenuItem::active()
            ->where('is_featured', true)
            ->with(['festivals', 'category'])
            ->get();

        $festival = Festival::running()
            ->with(['items' => fn ($q) => $q->where('is_active', true), 'items.festivals'])
            ->orderByDesc('starts_at')
            ->first();

        return view('pages.home', compact('categories', 'featured', 'festival'));
    }
}
