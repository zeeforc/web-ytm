<?php

namespace App\Http\Controllers;

use App\Models\TeacherActivity;

class TeacherActivityController extends Controller
{
    public function index()
    {
        $teachers = cache()->remember('teacher_activities_index', now()->addMinutes(10), function () {
            return TeacherActivity::query()
                ->select([
                    'id',
                    'teacher_activity_image',
                    'teacher_activity_title',
                    'teacher_activity_desk',
                    'date',
                    'slug',
                ])
                ->latest('date')
                ->get();
        });

        return view('teacher-activity-detail', compact('teachers'));
    }
}
