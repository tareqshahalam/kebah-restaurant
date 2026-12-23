<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '' || mb_strlen($q) > 50) {
            return response()->json(['items' => []]);
        }

        $safe = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);

        $items = MenuItem::query()
            ->where('is_active', true)
            ->whereHas('category', fn ($c) => $c->where('is_active', true))
            ->where(function ($w) use ($q, $safe) {
                if (mb_strlen($q) === 1) {
                    $w->where('name', 'like', "{$safe}%")
                      ->orWhere('name', 'like', "% {$safe}%");
                } else {
                    $w->where('name', 'like', "%{$safe}%")
                      ->orWhere('description', 'like', "%{$safe}%")
                      ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$safe}%"));
                }
            })
            ->with(['category', 'festivals'])
            ->orderByRaw(
                'CASE WHEN name LIKE ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END',
                ["{$safe}%", "% {$safe}%"]
            )
            ->orderBy('name')
            ->limit(12)
            ->get();

        return response()->json([
            'items' => $items->map(fn ($item) => $item->cardData())->values(),
        ]);
    }
}
