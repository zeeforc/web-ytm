<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentActivityController;
use App\Http\Controllers\StudyProfileController;
use App\Http\Controllers\TeacherActivityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/index', function () {
    return view('index');
});

Route::get('/student-activity', [StudentActivityController::class, 'index'])->name('students.index');
Route::get('/student-activity/{studentActivity:slug}', [StudentActivityController::class, 'show'])->name('students.show');

Route::get('/teacher', [TeacherActivityController::class, 'index'])->name('teacher.index');
Route::get('/teacher/{teacher:slug}', [TeacherActivityController::class, 'show'])->name('teacher.show');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

Route::get('/study', [StudyProfileController::class, 'index'])->name('study.index');

Route::get('/achievement', [PrestasiController::class, 'index'])->name('achievement.index');

Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');

Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/teacher', [TeacherActivityController::class, 'index'])
    ->name('teacher.index');

Route::get('/teacher/{teacher:slug}', [TeacherActivityController::class, 'show'])
    ->name('teacher.show');
