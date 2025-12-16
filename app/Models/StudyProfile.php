<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StudyProfile extends Model
{
    protected $fillable = [
        'study_profile_image',
        'study_profile_title',
        'study_profile_desk',
    ];

    public function getImageUrlAttribute(): string
    {
        if (!$this->study_profile_image) {
            return asset('assets/placeholder.jpg');
        }

        return Storage::url($this->study_profile_image);
    }


    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('study');
        });

        static::deleted(function () {
            cache()->forget('study');
        });
    }
}
