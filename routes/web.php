<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}/role', [App\Http\Controllers\AdminController::class, 'updateRole'])->name('admin.users.update_role');
});

Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/tasks/create', [App\Http\Controllers\TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [App\Http\Controllers\TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/applications', [App\Http\Controllers\TaskController::class, 'applications'])->name('tasks.applications');
    Route::post('/tasks/{task}/approve/{student}', [App\Http\Controllers\TaskController::class, 'approve'])->name('tasks.approve');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/student/tasks', [App\Http\Controllers\StudentController::class, 'index'])->name('student.tasks.index');
    Route::post('/tasks/{task}/apply', [App\Http\Controllers\StudentController::class, 'apply'])->name('tasks.apply');
    Route::post('/tasks/{task}/unapply', [App\Http\Controllers\StudentController::class, 'unapply'])->name('tasks.unapply');
    Route::post('/student/tasks/update-priorities', [App\Http\Controllers\StudentController::class, 'updatePriorities'])->name('student.tasks.update-priorities');
});

Route::get('lang/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

require __DIR__ . '/auth.php';
