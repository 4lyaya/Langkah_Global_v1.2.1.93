<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard - accessible by all admins
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Stop Impersonate - should be accessible without impersonate_users permission
    Route::post('/impersonate/stop', [AdminUserController::class, 'stopImpersonate'])->name('impersonate.stop');

    // Posts Management - requires manage_posts permission
    Route::middleware('permission:manage_posts')->group(function () {
        Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
        Route::get('/posts/{post}', [AdminPostController::class, 'show'])->name('posts.show');
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
        Route::post('/posts/bulk-action', [AdminPostController::class, 'bulkAction'])->name('posts.bulk-action');
        Route::patch('/posts/{post}/update-visibility', [AdminPostController::class, 'updateVisibility'])->name('posts.update-visibility');
    });

    // Users Management - requires manage_users permission
    Route::middleware('permission:manage_users')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Impersonation - requires impersonate_users permission
        Route::middleware('permission:impersonate_users')->group(function () {
            Route::post('/users/{user}/impersonate', [AdminUserController::class, 'impersonate'])->name('users.impersonate');
        });
    });

    // Admin Management - requires manage_admins permission
    Route::middleware('permission:manage_admins')->group(function () {
        Route::get('/admins', [AdminController::class, 'manageAdmins'])->name('admins.index');
        Route::get('/admin/admins/create', [AdminController::class, 'create'])->name('admins.create');
        Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
        Route::get('/admin/admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}', [AdminController::class, 'deleteAdmin'])->name('admins.delete');
    });

    // Analytics - requires view_analytics permission
    Route::middleware('permission:view_analytics')->group(function () {
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
        Route::get('/stats', [AdminController::class, 'getAdminStats'])->name('stats');
    });
});
