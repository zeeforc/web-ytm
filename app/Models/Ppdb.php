<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Ppdb extends Model
{
    protected $fillable = ['ppdb_image'];

    public function getImageUrlAttribute(): string
    {
        if (!$this->ppdb_image) {
            return asset('assets/placeholder.jpg');
        }

        return Storage::url($this->ppdb_image);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            cache()->forget('ppdb');
        });

        static::deleted(function () {
            cache()->forget('ppdb');
        });
    }
}
