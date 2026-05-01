<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicSessionController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\CourseAssignmentController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |-----------------------
        | DASHBOARD
        |-----------------------
        */
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        /*
        |-----------------------
        | ACADEMIC SETUP
        |-----------------------
        */

        // Sessions
        Route::prefix('sessions')->group(function () {
            Route::get('/', [AcademicSessionController::class, 'index'])->name('sessions.index');
            Route::get('/create', fn () => view('admin.sessions.create'))->name('sessions.create');
            Route::post('/', [AcademicSessionController::class, 'store'])->name('sessions.store');
        });

        // Levels
        Route::prefix('levels')->group(function () {
            Route::get('/', [LevelController::class, 'index'])->name('levels.index');
            Route::get('/create', fn () => view('admin.levels.create'))->name('levels.create');
            Route::post('/', [LevelController::class, 'store'])->name('levels.store');
            Route::delete('/{level}', [LevelController::class, 'destroy'])->name('levels.destroy');
        });

        // Semesters
        Route::resource('semesters', SemesterController::class)->only(['index', 'create']);

        /*
        |-----------------------
        | COURSES
        |-----------------------
        */
        Route::resource('courses', CourseController::class);
        Route::resource('course-assignments', CourseAssignmentController::class);

        /*
        |-----------------------
        | STUDENTS
        |-----------------------
        */
        Route::prefix('students')->group(function () {
            Route::get('/', [StudentController::class, 'index'])->name('students.index');
            Route::get('/create', [StudentController::class, 'create'])->name('students.create');
            Route::post('/', [StudentController::class, 'store'])->name('students.store');
            Route::get('/class-list/{session}/{level}', [StudentController::class, 'classList'])->name('students.class-list');
            Route::get('/{id}/results', [StudentController::class, 'results'])->name('students.results');
            Route::get('/{id}/cgpa', [StudentController::class, 'cgpa'])->name('students.cgpa');
        });

        /*
        |-----------------------
        | RESULTS MODULE
        |-----------------------
        */
        Route::prefix('results')->group(function () {
            Route::get('/', [ResultController::class, 'index'])->name('results.index');
            Route::get('/create', [ResultController::class, 'create'])->name('results.create');
            Route::post('/load', [ResultController::class, 'load'])->name('results.load');
            Route::post('/store', [ResultController::class, 'store'])->name('results.store');
        });
    });

/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
        ->name('student.dashboard');
});

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';