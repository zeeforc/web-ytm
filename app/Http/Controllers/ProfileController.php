<?php

namespace App\Http\Controllers;

use App\Models\TeacherStructure;
use App\Models\VisionMission;

class ProfileController extends Controller
{
    public function index()
    {
        $visis = cache()->remember('visimisi', now()->addMinutes(10), function () {
            return VisionMission::query()
                ->select(['id', 'visi_title', 'misi_title', 'visi_desk', 'misi_desk'])
                ->latest('id')
                ->get();
        });

        $all = cache()->remember('teacher_structure_all', now()->addMinutes(10), function () {
            return TeacherStructure::query()
                ->select(['id', 'name', 'image', 'position'])
                ->orderBy('id', 'asc')
                ->get();
        });

        $kepsek = $all->firstWhere('position', 'Kepala Sekolah');
        $gurus = $all->where('position', 'Tenaga Pendidik')->values();

        return view('profile', compact('visis', 'kepsek', 'gurus'));
    }
}
