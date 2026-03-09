<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/',                [ProfileController::class, 'edit'])->name('edit');
        Route::put('/',                [ProfileController::class, 'update'])->name('update');
        Route::put('/password',        [ProfileController::class, 'updatePassword'])->name('password');
    });

    // Projects
    Route::resource('projects', ProjectController::class);
    Route::prefix('projects/{project}')->name('projects.')->group(function () {
        Route::post('/files',              [ProjectController::class, 'uploadFile'])->name('files.upload');
        Route::delete('/files/{file}',     [ProjectController::class, 'deleteFile'])->name('files.delete');
        Route::post('/members',            [ProjectController::class, 'addMember'])->name('members.add');
        Route::delete('/members/{user}',   [ProjectController::class, 'removeMember'])->name('members.remove');
    });

    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::prefix('tasks/{task}')->name('tasks.')->group(function () {
        Route::patch('/status',            [TaskController::class, 'updateStatus'])->name('status');
        Route::post('/comments',           [TaskController::class, 'addComment'])->name('comments.store');
        Route::delete('/comments/{comment}', [TaskController::class, 'deleteComment'])->name('comments.destroy');
        Route::post('/files',              [TaskController::class, 'uploadFile'])->name('files.upload');
        Route::delete('/files/{file}',     [TaskController::class, 'deleteFile'])->name('files.delete');
    });
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users',                    [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}',             [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/toggle',    [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
    Route::patch('/users/{user}/role',      [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}',          [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Projects (admin view)
    Route::get('/projects',                 [AdminProjectController::class, 'index'])->name('projects.index');
    Route::delete('/projects/{project}',    [AdminProjectController::class, 'destroy'])->name('projects.destroy');
});
