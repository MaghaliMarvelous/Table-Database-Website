<?php

use App\Http\Controllers\Admin\AdminKontakController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminProfilController;
use App\Http\Controllers\Admin\AdminGuardianController;
use App\Http\Controllers\Admin\AdminClassroomController;
use App\Http\Controllers\Admin\AdminSubjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', [ProfilController::class, 'index']);
Route::get('/profil', [ProfilController::class, 'profil']);
Route::get('/kontak', [KontakController::class, 'kontak']);
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/student', [StudentController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'index']);
Route::get('/classroom', [ClassroomController::class, 'index']);
Route::get('/teacher', [TeacherController::class, 'index']);
Route::get('/subject', [SubjectController::class, 'index']);


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/profil', [AdminProfilController::class, 'index']);
    Route::get('/kontak', [AdminKontakController::class, 'index']);

    Route::get('/students', [AdminStudentController::class, 'index'])->name('admin.students.index');
    Route::post('/students', [AdminStudentController::class, 'store'])->name('admin.students.store');
    Route::put('/students/{student}', [AdminStudentController::class, 'update'])->name('admin.students.update');
    Route::delete('/students/{student}', [AdminStudentController::class, 'destroy'])->name('admin.students.destroy');

    Route::get('/guardians', [AdminGuardianController::class, 'index'])->name('admin.guardians.index');
    Route::post('/guardians', [AdminGuardianController::class, 'store'])->name('admin.guardians.store');
    Route::put('/guardians/{guardian}', [AdminGuardianController::class, 'update'])->name('admin.guardians.update');
    Route::delete('/guardians/{guardian}', [AdminGuardianController::class, 'destroy'])->name('guardians.destroy');

    Route::get('/classrooms', [AdminClassroomController::class, 'index'])->name('admin.classroom.index');
    Route::post('/classrooms', [AdminClassroomController::class, 'store'])->name('admin.classroom.store');
    Route::put('/classrooms/{classroom}', [AdminClassroomController::class, 'update'])->name('admin.classroom.update');
    Route::delete('/classrooms/{classroom}', [AdminClassroomController::class, 'destroy'])->name('admin.classroom.destroy');

    Route::get('/teacher', [AdminTeacherController::class, 'index'])->name('admin.teacher.index');
    Route::post('/teacher', [AdminTeacherController::class, 'store'])->name('admin.teacher.store');
    Route::put('/teacher/{teacher}', [AdminTeacherController::class, 'update'])->name('admin.teacher.update');
    Route::delete('/teacher/{teacher}', [AdminTeacherController::class, 'destroy'])->name('admin.teacher.destroy');

    Route::get('/subject', [AdminSubjectController::class, 'index'])->name('admin.subject.index');
    Route::post('/subject', [AdminSubjectController::class, 'store'])->name('admin.subject.store');
    Route::put('/subject/{subject}', [AdminSubjectController::class, 'update'])->name('admin.subject.update');
    Route::delete('/subject/{subject}', [AdminSubjectController::class, 'destroy'])->name('admin.subject.destroy');

});



