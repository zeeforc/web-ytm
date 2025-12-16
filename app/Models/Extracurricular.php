<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Extracurricular extends Model
{
    protected $fillable = [
        'extra_image',
        'extra_title',
        'extra_desk',
    ];

    public function getImageUrlAttribute(): string
    {
        if (!$this->extra_image) {
            return asset('assets/placeholder.jpg');
        }

        return Storage::url($this->extra_image);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('extra');
        });

        static::deleted(function () {
            cache()->forget('extra');
        });
    }
}
