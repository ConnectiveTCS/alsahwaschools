<?php

use App\Http\Controllers\Settings;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Mail Preview Route (for development only)
Route::get('/mail/preview/welcome', function () {
    $user = new \stdClass();
    $user->name = 'John Doe';
    $user->email = 'john@example.com';
    $password = 'password123';

    return new \App\Mail\WelcomeEmail($user, $password);
})->name('mail.preview.welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Info\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserAssignController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy', 'show']);
    Route::put('users/password/{user}', [\App\Http\Controllers\Admin\UserAssignController::class, 'resetPassword'])->name('users.resetPassword');
    Route::get('settings/profile', [Settings\ProfileController::class, 'edit'])->name('settings.profile.edit');
    Route::put('settings/profile', [Settings\ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [Settings\ProfileController::class, 'destroy'])->name('settings.profile.destroy');
    Route::get('settings/password', [Settings\PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('settings/password', [Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('settings/appearance', [Settings\AppearanceController::class, 'edit'])->name('settings.appearance.edit');
});

require __DIR__ . '/auth.php';
