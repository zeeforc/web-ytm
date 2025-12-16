<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galeries = cache()->remember('galeri', now()->addMinutes(10), function () {
            return Gallery::query()
                ->select(['id', 'gallery_image'])
                ->latest('id')
                ->get();
        });
        return view('gallery', compact('galeries'));
    }
}
