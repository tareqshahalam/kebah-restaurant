<?php

namespace App\Models;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Festival extends Model
{
    protected $fillable = [
        'title', 'slug', 'badge_text', 'greeting', 'description', 'banner',
        'discount_type', 'discount_value', 'starts_at', 'ends_at', 'is_active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'discount_value' => 'integer',
    ];

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class)->withPivot('discount_type', 'discount_value');
    }

    public function isRunning(): bool
    {
        return $this->is_active && now()->between($this->starts_at, $this->ends_at);
    }

    public function scopeRunning($query)
    {
        return $query->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now());
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) {
            return 'Off';
        }
        if ($this->starts_at->isFuture()) {
            return 'Scheduled';
        }
        if ($this->ends_at->isPast()) {
            return 'Ended';
        }

        return 'Running now';
    }

    // Apply the same discount to all selected food items
    public function syncDiscounts(): void
    {
        $this->items()->newPivotStatement()
            ->where('festival_id', $this->id)
            ->update([
                'discount_type' => $this->discount_type,
                'discount_value' => $this->discount_value,
            ]);

        Cache::forget('search_items');
        Cache::forget('ai_context');
    }

    protected static function booted(): void
    {
        static::saving(function (self $m) {
            if (blank($m->slug)) {
                $base = Str::slug($m->title) ?: 'offer';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->when($m->exists, fn ($q) => $q->whereKeyNot($m->getKey()))->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $m->slug = $slug;
            }
        });

        static::saved(function (self $m) {
            if ($m->banner && ($m->wasRecentlyCreated || $m->wasChanged('banner'))) {
                ImageService::variants($m->banner, [768, 1280]);
            }
            Cache::forget('search_items');
            Cache::forget('ai_context');
        });

        static::deleted(function () {
            Cache::forget('search_items');
            Cache::forget('ai_context');
        });
    }
}
