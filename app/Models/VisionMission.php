<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VisionMission extends Model
{
    protected $fillable = [
        'visi_title',
        'misi_title',
        'visi_desk',
        'misi_desk',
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
            cache()->forget('visimisi');
        });

        static::deleted(function () {
            cache()->forget('visimisi');
        });
    }
}
