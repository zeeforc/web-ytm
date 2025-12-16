<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeacherActivity extends Model
{
    protected $fillable = [
        'teacher_activity_image',
        'teacher_activity_title',
        'teacher_activity_desk',
        'date',
        'slug',
    ];

    public function getImageUrlAttribute(): string
    {
        if (! $this->teacher_activity_image) {
            return asset('assets/placeholder.jpg');
        }

        return asset('storage/' . $this->teacher_activity_image);
    }

    protected static function booted(): void
    {
        static::saving(function (TeacherActivity $teacher) {
            if (empty($teacher->slug) && ! empty($teacher->teacher_activity_title)) {
                $base = Str::slug($teacher->teacher_activity_title);
                $slug = $base;
                $i = 1;

                while (
                    static::where('slug', $slug)
                    ->where('id', '!=', $teacher->id ?? 0)
                    ->exists()
                ) {
                    $slug = $base . '-' . $i++;
                }

                $teacher->slug = $slug;
            }
        });

        static::saved(fn() => cache()->forget('teacher_activities_index'));
        static::deleted(fn() => cache()->forget('teacher_activities_index'));
    }
}
