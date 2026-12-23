<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnlineService extends Model
{
    protected $fillable = ['name', 'url', 'logo', 'color', 'is_active', 'sort'];

    protected $casts = ['is_active' => 'boolean'];

    // Active services that have a URL
    public function scopeVisible($query)
    {
        return $query->where('is_active', true)->whereNotNull('url')->orderBy('sort');
    }

    // Fetch from database only once per request (instead of 37 times for 37 cards)
    public static function cachedVisible()
    {
        return once(fn () => static::visible()->get());
    }

    protected static function booted(): void
    {
        static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('ai_context'));
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('ai_context'));
    }
}
