<?php

use App\Http\Controllers\Roles\RoleController;
use App\Http\Controllers\Users\AuthorizationController;
use App\Http\Controllers\Users\EmailVerificationController;
use App\Http\Controllers\Users\ResetPasswordController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/users', [UserController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:admin-panel'])->name('users');
Route::get('/user/create', [UserController::class, 'create'])
    ->middleware('guest')->name('register');
Route::post('/user', [UserController::class, 'store'])
    ->middleware('guest')->name('user.store');
Route::get('/user', [UserController::class, 'show'])
    ->middleware(['auth', 'verified', 'active'])->name('user.dashboard');
Route::get('/user/{user}/edit', [UserController::class, 'edit'])
    ->middleware(['auth', 'verified', 'active'])->name('user.edit');
Route::put('/user/{user}', [UserController::class, 'update'])
    ->middleware(['auth', 'verified', 'active'])->name('user.update');
Route::delete('/user/{user}', [UserController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'active'])->name('user.destroy');

Route::get('/forgot-password', [ResetPasswordController::class, 'passwordRequest'])
    ->name('password.request');
Route::post('/forgot-password', [ResetPasswordController::class, 'passwordEmail'])
    ->middleware('throttle:2,1')->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'passwordReset'])
    ->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'passwordUpdate'])
    ->name('password.update');

Route::get('/login', [AuthorizationController::class, 'login'])
    ->middleware('guest')->name('login');
Route::post('/login', [AuthorizationController::class, 'authorizationUser'])
    ->middleware(['guest', 'throttle:2,1'])->name('authorization.user');
Route::get('/logout', [AuthorizationController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
    ->middleware('auth', 'unverified')->name('verification.notice');
Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
    ->middleware(['auth', 'unverified', 'throttle:2,1'])->name('verification.send');
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['auth', 'unverified', 'signed'])->name('verification.verify');

Route::get('/role', [RoleController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:boss-panel'])->name('roles');
Route::get('/role/create', [RoleController::class, 'create'])
    ->middleware(['auth', 'verified', 'can:boss-panel'])->name('role.create');
Route::post('/role', [RoleController::class, 'store'])
    ->middleware(['auth', 'verified','can:boss-panel' ])->name('role.store');
Route::get('/role/{role}/edit', [RoleController::class, 'edit'])
    ->middleware(['auth', 'verified', 'can:boss-panel'])->name('role.edit');
Route::put('/role/{role}', [RoleController::class, 'update'])
    ->middleware(['auth', 'verified', 'can:boss-panel'])->name('role.update');
    Route::delete('/role/{role}', [RoleController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'can:boss-panel'])->name('role.destroy');
