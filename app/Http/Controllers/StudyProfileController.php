<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\SchoolFacilities;
use App\Models\StudyProfile;

class StudyProfileController extends Controller
{
    public function index()
    {
        $studies = cache()->remember('study', now()->addMinutes(10), function () {
            return StudyProfile::query()
                ->select(['id', 'study_profile_image', 'study_profile_title', 'study_profile_desk'])
                ->latest('id')
                ->first();
        });

        $extras = cache()->remember('extra', now()->addMinutes(10), function () {
            return Extracurricular::query()
                ->select(['id', 'extra_image', 'extra_title', 'extra_desk'])
                ->latest('id')
                ->get();
        });

        $saranas = cache()->remember('sarana', now()->addMinutes(10), function () {
            return SchoolFacilities::query()
                ->select(['id', 'facility_image', 'facility_title', 'facility_desk'])
                ->latest('id')
                ->get();
        });
        return view('study', compact('studies', 'extras', 'saranas'));
    }
}
