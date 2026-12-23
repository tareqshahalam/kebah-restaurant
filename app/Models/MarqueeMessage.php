<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarqueeMessage extends Model
{
    protected $fillable = ['text', 'starts_at', 'ends_at', 'is_active', 'sort'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Messages eligible to be displayed right now
    public function scopeVisible($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('sort');
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) {
            return 'Off';
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'Scheduled';
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return 'Ended';
        }

        return 'Showing now';
    }
}
