<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SchoolFacilities extends Model
{
    protected $fillable = [
        'facility_image',
        'facility_title',
        'facility_desk',
    ];

    public function getImageUrlAttribute(): string
    {
        if (!$this->facility_image) {
            return asset('assets/placeholder.jpg');
        }

        return Storage::url($this->facility_image);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('sarana');
        });

        static::deleted(function () {
            cache()->forget('sarana');
        });
    }
}
