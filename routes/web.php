<?php

use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ресурсные маршруты для упражнений и тренировок
Route::resource('exercises', ExerciseController::class);
Route::resource('workouts', WorkoutController::class);

// Дополнительные маршруты для подходов (в рамках тренировок)
Route::post('/workouts/{workout}/sets', [WorkoutController::class, 'addSet'])->name('workouts.sets.store');
Route::delete('/workouts/{workout}/sets/{set}', [WorkoutController::class, 'deleteSet'])->name('workouts.sets.destroy');

Route::resource('exercises', ExerciseController::class)->only(['index', 'create', 'store']);
