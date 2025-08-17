<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Registration routes
Route::get('/register', [App\Http\Controllers\RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [App\Http\Controllers\RegisterController::class, 'register']);

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/student/dashboard', [App\Http\Controllers\DashboardController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/teacher/dashboard', [App\Http\Controllers\DashboardController::class, 'teacherDashboard'])->name('teacher.dashboard');
});
