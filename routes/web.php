<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;

Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');


Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');


Route::get('/profil', [ProfilController::class, 'index'])->name('profil');


Route::get('/student', [StudentController::class, 'index'])->name(name: 'student');

Route::get('/guardian', [GuardianController::class, 'index'])->name(name: 'guardian');

Route::get('/classroom', [ClassroomController::class, 'index'])->name(name: 'classroom');

Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');

Route::get('/subject', [SubjectController::class, 'index'])->name('subject');

