<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MenuItem extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'portion',
        'price', 'image', 'is_featured', 'is_active', 'sort',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function festivals(): BelongsToMany
    {
        return $this->belongsToMany(Festival::class)->withPivot('discount_type', 'discount_value');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }

    // Currently running offer (or null if none)
    public function currentOffer(): ?Festival
    {
        return $this->festivals->first(fn (Festival $f) => $f->isRunning());
    }

    // Price after discount
    public function finalPrice(): int
    {
        $offer = $this->currentOffer();
        if (! $offer) {
            return $this->price;
        }

        $p = $offer->pivot;
        $price = $p->discount_type === 'percent'
            ? (int) round($this->price * (100 - $p->discount_value) / 100)
            : (int) $p->discount_value;

        return max(0, min($price, $this->price));
    }

    // Discount percentage (for displaying on badge)
    public function discountPercent(): ?int
    {
        $final = $this->finalPrice();
        if ($final >= $this->price || $this->price === 0) {
            return null;
        }

        return (int) round(100 - ($final / $this->price * 100));
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }

    public function cardData(?string $category = null): array
    {
        $final = $this->finalPrice();
        $pct = $this->discountPercent();
        $offer = $pct ? $this->currentOffer() : null;

        return [
            'name' => $this->name,
            'cat' => $category ?? $this->category?->name,
            'portion' => $this->portion,
            'desc' => $this->description,
            'price' => $this->price,
            'final' => $final,
            'badge' => $offer ? $offer->badge_text . ' -' . $pct . '%' : null,
            'img' => \App\Support\Img::best($this->image, 960),
            'thumb' => \App\Support\Img::best($this->image, 480),
        ];
    }

    protected static function booted(): void
    {
        // Generate slug from name
        static::saving(function (self $m) {
            if (blank($m->slug)) {
                $base = \Illuminate\Support\Str::slug($m->name) ?: 'item';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->when($m->exists, fn ($q) => $q->whereKeyNot($m->getKey()))->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $m->slug = $slug;
            }
        });

        static::saved(function (self $m) {
            // Generate smaller WebP copies when a new image is uploaded
            if ($m->image && ($m->wasRecentlyCreated || $m->wasChanged('image'))) {
                \App\Services\ImageService::variants($m->image, [480, 960]);
            }
            \Illuminate\Support\Facades\Cache::forget('search_items');
            \Illuminate\Support\Facades\Cache::forget('ai_context');
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('search_items');
            \Illuminate\Support\Facades\Cache::forget('ai_context');
        });
    }
}
