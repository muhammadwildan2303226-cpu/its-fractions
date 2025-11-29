<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PretestController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\PosttestController;
use App\Http\Controllers\TeacherController;

// ===================== HOME ==========================
Route::get('/', fn() => view('home'))->name('home');

// ===================== AUTH ROUTES ====================
require __DIR__ . '/auth.php';


// ======================================================
// ROUTES YANG BUTUH LOGIN
// ======================================================
Route::middleware('auth')->group(function () {

    // ========== DASHBOARD REDIRECT SESUAI ROLE ==========
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return match ($user->role) {
            'teacher' => redirect()->route('teacher.home'),
            'admin'   => redirect('/admin/home'),
            default   => redirect()->route('student.home'),
        };
    })->name('dashboard');



    // ======================================================
    // =============== DASHBOARD GURU ========================
    // ======================================================
    Route::get('/teacher/home', [TeacherController::class, 'dashboard'])
        ->name('teacher.home');



    // ======================================================
    // =============== DASHBOARD SISWA =======================
    // ======================================================

    // HOME SISWA
    Route::get('/student/home', [DiagnosisController::class, 'dashboard'])
        ->name('student.home');

    // PRETEST
    Route::get('/student/pretest', [PretestController::class, 'index'])
        ->name('student.pretest');
    Route::post('/student/pretest/submit', [PretestController::class, 'submit'])
        ->name('student.pretest.submit');

    // DIAGNOSIS
    Route::get('/student/diagnosis', [DiagnosisController::class, 'index'])
        ->name('student.diagnosis');

    // MATERIAL
    Route::get('/student/materials', [MaterialController::class, 'index'])
        ->name('student.materials');
    Route::get('/student/material/{kc}', [MaterialController::class, 'show'])
        ->name('student.material.detail');

    // PRACTICE
    Route::get('/student/practice/{kc}', [PracticeController::class, 'start'])
        ->name('student.practice.start');
    Route::post('/student/practice/{kc}/submit', [PracticeController::class, 'submit'])
        ->name('student.practice.submit');
    Route::get('/student/practice/{kc}/result', [PracticeController::class, 'result'])
        ->name('student.practice.result');

    // POSTTEST
    Route::get('/student/posttest', [PosttestController::class, 'index'])
        ->name('student.posttest');
    Route::post('/student/posttest/submit', [PosttestController::class, 'submit'])
        ->name('student.posttest.submit');
    Route::get('/student/posttest/result/{id}', [PosttestController::class, 'result'])
        ->name('student.posttest.result');

});
