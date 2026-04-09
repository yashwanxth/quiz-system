<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('quizzes.index'));

// ── Quizzes ───────────────────────────────────────────────────────────────────
Route::resource('quizzes', QuizController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy']);

// Start a new attempt for a quiz
Route::post('quizzes/{quiz}/start', [QuizController::class, 'start'])
    ->name('quizzes.start');

// ── Attempts ──────────────────────────────────────────────────────────────────
Route::get('attempts/{attempt}/take',   [AttemptController::class, 'take'])
    ->name('attempts.take');

Route::post('attempts/{attempt}/submit', [AttemptController::class, 'submit'])
    ->name('attempts.submit');

Route::get('attempts/{attempt}/result', [AttemptController::class, 'result'])
    ->name('attempts.result');
