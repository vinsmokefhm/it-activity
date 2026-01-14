<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskProgressLogController;
use App\Http\Controllers\TaskScheduleController;
use App\Models\Task;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard',[
        'totalTasks'  => Task::count(),
        'inProgress'  => Task::where('status', 'in_progress')->count(),
        'done'        => Task::where('status', 'done')->count(),
        'latestTasks' => Task::latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // IT-Activity routes
    Route::resource('projects', ProjectController::class);
    Route::resource('tasks', TaskController::class);

    Route::post('tasks/{task}/progress', [TaskProgressLogController::class, 'store'])
        ->name('tasks.progress.store');

    Route::post('tasks/{task}/schedules', [TaskScheduleController::class, 'store'])
        ->name('tasks.schedules.store');

    Route::delete('tasks/schedules/{schedule}', [TaskScheduleController::class, 'destroy'])
        ->name('tasks.schedules.destroy');
});

require __DIR__.'/auth.php';
