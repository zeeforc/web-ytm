<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StudentActivity extends Model
{
    protected $fillable = [
        'activity_image',
        'activity_title',
        'activity_desk',
        'date',
        'slug',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->activity_image) {
            return asset('assets/placeholder.jpg');
        }

        return asset('storage/' . $this->activity_image);
    }

    protected static function booted(): void
    {
        static::saving(function (StudentActivity $activity) {
            if (empty($activity->slug) && ! empty($activity->activity_title)) {
                $base = Str::slug($activity->activity_title);
                $slug = $base;
                $i = 1;

                while (
                    static::where('slug', $slug)
                    ->where('id', '!=', $activity->id ?? 0)
                    ->exists()
                ) {
                    $slug = $base . '-' . $i++;
                }

                $activity->slug = $slug;
            }
        });

        static::saved(function () {
            cache()->forget('activity_latest');
            cache()->flush();
        });

        static::deleted(function () {
            cache()->forget('activity_latest');
            cache()->flush();
        });
    }
}
