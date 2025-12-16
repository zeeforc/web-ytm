<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TeacherStructure extends Model
{
    protected $fillable = [
        'image',
        'name',
        'position',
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
            cache()->forget('tenaga_pendidik');
            cache()->forget('kepsek');
        });

        static::deleted(function () {
            cache()->forget('tenaga_pendidik');
            cache()->forget('kepsek');
        });
    }
}
