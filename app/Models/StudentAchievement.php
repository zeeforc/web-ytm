<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StudentAchievement extends Model
{
    protected $fillable = [
        'image'
    ];

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('assets/placeholder.jpg');
        }

        return Storage::url($this->image);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('prestasi');
        });

        static::deleted(function () {
            cache()->forget('prestasi');
        });
    }
}
