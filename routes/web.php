<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin,staff,student'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    Route::get('/complaints/create', [ComplaintController::class, 'create'])
        ->middleware('role:student')->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])
        ->middleware('role:student')->name('complaints.store');
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{complaint}/photo/{type}', [ComplaintController::class, 'photo'])
        ->whereIn('type', ['complaint', 'completion'])
        ->name('complaints.photo');

    Route::post('/complaints/{complaint}/feedback', [FeedbackController::class, 'store'])
        ->middleware('role:student')->name('feedback.store');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/complaints', [AdminController::class, 'complaints'])->name('complaints');
        Route::post('/complaints/{complaint}/assign', [AdminController::class, 'assign'])->name('assign');
        Route::post('/complaints/{complaint}/reject', [AdminController::class, 'reject'])->name('reject');
        Route::post('/complaints/{complaint}/close', [AdminController::class, 'close'])->name('close');

        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'createStaff'])->name('users.create');
        Route::put('/users/{user}', [AdminController::class, 'updateStaff'])->name('users.update');
        Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleStaffStatus'])->name('users.toggle');

        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminController::class, 'createCategory'])->name('categories.create');
        Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::patch('/categories/{category}/toggle', [AdminController::class, 'toggleCategoryStatus'])->name('categories.toggle');
        Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });

    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/tasks', [StaffController::class, 'tasks'])->name('tasks');
        Route::post('/tasks/{complaint}/status', [StaffController::class, 'updateStatus'])->name('status');
    });
});
