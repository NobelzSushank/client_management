<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\Auth\AuthController;
use Modules\User\Http\Controllers\Auth\PasswordController;
use Modules\User\Http\Controllers\RoleController;
use Modules\User\Http\Controllers\UserController;

Route::post('register', [AuthController::class, 'register']);
Route::post("login", [AuthController::class, "login"])->name("login");
Route::post("logout", [AuthController::class, "logout"])->name("logout");
Route::post('forgot/password', [PasswordController::class, 'forgot']);
Route::post('reset/password', [PasswordController::class, 'reset'])->name('pwd.reset');


Route::middleware(['auth:api'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});