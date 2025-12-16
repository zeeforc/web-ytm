<?php

namespace App\Http\Controllers;

use App\Models\StudentAchievement;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = cache()->remember('prestasi', now()->addMinutes(10), function () {
            return StudentAchievement::query()
                ->select(['id', 'image'])
                ->latest('id')
                ->get();
        });
        return view('achievement', compact('prestasis'));
    }
}
