<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\TuitionPostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public tutor and tuition post viewing
Route::get('/tutors', [TutorController::class, 'index'])->name('tutors.index');
Route::get('/tutors/{tutor}', [TutorController::class, 'show'])->name('tutors.show');
Route::get('/tuition-posts', [TuitionPostController::class, 'index'])->name('tuition-posts.index');
Route::get('/subjects', [TutorController::class, 'subjects'])->name('subjects.index');

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Student routes
    Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':student'])->group(function () {
        Route::get('/student/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');
        Route::get('/tuition-posts/create', [TuitionPostController::class, 'create'])->name('tuition-posts.create');
        Route::post('/tuition-posts', [TuitionPostController::class, 'store'])->name('tuition-posts.store');
        Route::get('/tuition-posts/my-posts', [TuitionPostController::class, 'myPosts'])->name('tuition-posts.my-posts');
        Route::put('/tuition-posts/{tuitionPost}/close', [TuitionPostController::class, 'close'])->name('tuition-posts.close');
    });
    
    // Tutor routes
    Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':tutor'])->group(function () {
        Route::get('/tutor/dashboard', [DashboardController::class, 'tutor'])->name('tutor.dashboard');
        Route::get('/tutor/profile', [TutorController::class, 'profile'])->name('tutor.profile');
        Route::put('/tutor/profile', [TutorController::class, 'updateProfile'])->name('tutor.profile.update');
        Route::get('/tutor/applications', [TutorController::class, 'applications'])->name('tutor.applications');
    });
    
    // Admin routes
    Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/tuition-posts', [AdminController::class, 'tuitionPosts'])->name('admin.tuition-posts');
        Route::put('/admin/tuition-posts/{tuitionPost}/approve', [AdminController::class, 'approveTuitionPost'])->name('admin.tuition-posts.approve');
        Route::delete('/admin/tuition-posts/{tuitionPost}', [AdminController::class, 'deleteTuitionPost'])->name('admin.tuition-posts.delete');
        Route::put('/admin/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
    });
    
    // Common authenticated routes
    Route::get('/profile/edit', [DashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages.index');
    Route::post('/tuition-posts/apply', [TuitionPostController::class, 'apply'])->name('tuition-posts.apply');
});

// Public tuition post viewing (moved after protected routes to avoid conflicts)
Route::get('/tuition-posts/{tuitionPost}', [TuitionPostController::class, 'show'])->name('tuition-posts.show');
