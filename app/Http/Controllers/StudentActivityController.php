<?php

namespace App\Http\Controllers;

use App\Models\StudentActivity;

class StudentActivityController extends Controller
{
    public function index()
    {
        $latest = cache()->remember('activity_latest', now()->addMinutes(10), function () {
            return StudentActivity::query()
                ->select(['id', 'activity_image', 'activity_title', 'activity_desk', 'date', 'slug'])
                ->latest('date')
                ->first();
        });

        $others = cache()->remember(
            'activity_others_page_' . request('page', 1),
            now()->addMinutes(10),
            function () use ($latest) {
                return StudentActivity::query()
                    ->select(['id', 'activity_image', 'activity_title', 'activity_desk', 'date', 'slug'])
                    ->when($latest, fn($q) => $q->whereKeyNot($latest->id))
                    ->latest('date')
                    ->simplePaginate(6);
            }
        );

        return view('activity-detail', compact('latest', 'others'));
    }
}
