<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'appName' => config('app.name'),
        'laravelVersion' => app()->version(),
        'phpVersion' => PHP_VERSION,
        'serverTime' => now()->toDayDateTimeString(),
        'environment' => app()->environment(),
    ]);
})->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'app' => 'Mini Tasks',
    ]);
})->name('health');

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
