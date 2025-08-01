<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RedirectIfAuthenticatedWithRole;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\TeacherSubjectController;



Route::resource('teachers', TeacherController::class);
Route::resource('students', StudentController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('enrollments', EnrollmentController::class);
Route::resource('grades', GradeController::class);
Route::resource('attendances', AttendanceController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/docente', function () {
    return view('docente');
})->middleware(['auth', 'role:docente'])->name('docente.dashboard');

Route::get('/estudiante', function () {
    return view('estudiante');
})->middleware(['auth', 'role:estudiante'])->name('estudiante.dashboard');


Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role !== 'admin') {
        return redirect("/{$user->role}"); // Te lleva a /docente o /estudiante si no es admin
    }

    return view('dashboard'); // Solo admins ven esta vista
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/teachers/{teacher}/subjects', [TeacherSubjectController::class, 'edit'])->name('admin.teachers.subjects.edit');
    Route::post('/teachers/{teacher}/subjects', [TeacherSubjectController::class, 'update'])->name('admin.teachers.subjects.update');
    Route::resource('subjects', SubjectController::class);
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
