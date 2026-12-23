<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'image', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            if (blank($m->slug)) {
                $base = Str::slug($m->name) ?: 'category';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->when($m->exists, fn ($q) => $q->whereKeyNot($m->getKey()))->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $m->slug = $slug;
            }
        });

        $clear = function () {
            Cache::forget('search_items');
            Cache::forget('ai_context');
        };
        static::saved($clear);
        static::deleted($clear);
    }
}
