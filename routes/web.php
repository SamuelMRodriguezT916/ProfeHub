<?php

use App\Http\Controllers\Admin\ProfesorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfesorPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfesorPublicController::class, 'index'])->name('home');
Route::get('/profesores', [ProfesorPublicController::class, 'index'])->name('profesores.index');
Route::get('/profesores/{profesor}', [ProfesorPublicController::class, 'show'])->name('profesores.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('profesores', ProfesorController::class)
            ->names('admin.profesores')
            ->parameters(['profesores' => 'profesor']);
    });
