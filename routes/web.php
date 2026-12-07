<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\AIChatController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Guru\ExerciseManagementController;
use App\Http\Controllers\Guru\ModuleManagementController; // Import Controller Modul Guru
use App\Http\Controllers\Guru\StudentMonitoringController;
use Illuminate\Support\Facades\Route;

// --------------------------------------------------------------------------
// Route Publik
// --------------------------------------------------------------------------
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Google SSO
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// --------------------------------------------------------------------------
// Route Pengguna Terautentikasi (Harus Login)
// --------------------------------------------------------------------------
Route::middleware(['auth'])->group(function () {

    // Profil Pengguna Umum (Bisa diakses Siswa & Guru)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ----------------------------------------------------------------------
    // Route Khusus Siswa (Workspace Latihan C++ & AI Tutor)
    // ----------------------------------------------------------------------
    Route::middleware(['role:siswa'])->group(function () {
        // Dashboard Katalog Soal & Status Pembelajaran Siswa
        Route::get('/dashboard', [ExerciseController::class, 'index'])->name('dashboard');

        // Fitur IDE C++ & Gemini AI
        Route::get('/exercise/{id}', [ExerciseController::class, 'show'])->name('exercise.show');
        Route::post('/exercise/{id}/run', [ExerciseController::class, 'runCode'])
            ->middleware('throttle:20,1')
            ->name('exercise.run');
        Route::post('/ai/ask', [AIChatController::class, 'ask'])
            ->middleware('throttle:15,1')
            ->name('ai.ask');
    });

    // ----------------------------------------------------------------------
    // Route Khusus Guru (Kelola Soal & Modul Praktikum)
    // ----------------------------------------------------------------------
    Route::middleware(['role:guru'])->prefix('guru')->name('guru.')->group(function () {
        // Kelola Soal
        Route::get('/exercises', [ExerciseManagementController::class, 'index'])->name('exercises.index');
        Route::get('/exercises/create', [ExerciseManagementController::class, 'create'])->name('exercises.create');
        Route::post('/exercises', [ExerciseManagementController::class, 'store'])->name('exercises.store');
        Route::get('/exercises/{id}/edit', [ExerciseManagementController::class, 'edit'])->name('exercises.edit');
        Route::put('/exercises/{id}', [ExerciseManagementController::class, 'update'])->name('exercises.update');
        Route::delete('/exercises/{id}', [ExerciseManagementController::class, 'destroy'])->name('exercises.destroy');

        // Kelola Modul (Menyelesaikan error Route [guru.modules.index] not defined)
        Route::get('/modules', [ModuleManagementController::class, 'index'])->name('modules.index');
        Route::post('/modules', [ModuleManagementController::class, 'store'])->name('modules.store');
        Route::delete('/modules/{id}', [ModuleManagementController::class, 'destroy'])->name('modules.destroy');

        // Monitoring Progres & AI Fading Siswa
        Route::get('/students', [StudentMonitoringController::class, 'index'])->name('students.index');
        Route::get('/students/export', [StudentMonitoringController::class, 'export'])->name('students.export');
        Route::get('/students/{id}', [StudentMonitoringController::class, 'show'])->name('students.show');
    });

});

require __DIR__.'/auth.php';