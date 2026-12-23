<?php

namespace App\Models;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class GalleryImage extends Model
{
    protected $fillable = ['image', 'caption', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeVisible($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }

    protected static function booted(): void
    {
        static::saved(function (self $model) {
            if ($model->wasRecentlyCreated || $model->wasChanged('image')) {
                ImageService::variants($model->image, [640, 1280]);
            }
        });

        static::deleted(function (self $model) {
            $info = pathinfo($model->image);
            File::delete(public_path($model->image));
            File::delete(File::glob(public_path($info['dirname'].'/opt/'.$info['filename'].'-*.webp')));
        });
    }
}
