<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = [
        'gallery_image'
    ];

    protected $casts = [
        'gallery_image' => 'array'
    ];

    public function getImageUrlsAttribute(): array
    {
        $images = $this->gallery_image;

        if (empty($images)) {
            return [asset('assets/placeholder.jpg')];
        }

        return collect(Arr::wrap($images))
            ->filter()
            ->map(fn($path) => Storage::url($path))
            ->values()
            ->all();
    }

    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('galeri');
        });

        static::deleted(function () {
            cache()->forget('galeri');
        });
    }
}
