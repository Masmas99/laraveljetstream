<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('can:dashboard.view')->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        // Users
        Route::get('users', [UserController::class, 'index'])
            ->middleware('can:users.view')
            ->name('users.index');
        Route::get('users/create', [UserController::class, 'create'])
            ->middleware('can:users.create')
            ->name('users.create');
        Route::post('users', [UserController::class, 'store'])
            ->middleware('can:users.create')
            ->name('users.store');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('can:users.update')
            ->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])
            ->middleware('can:users.update')
            ->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])
            ->middleware('can:users.delete')
            ->name('users.destroy');

        // Roles
        Route::get('roles', [RoleController::class, 'index'])
            ->middleware('can:roles.view')
            ->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])
            ->middleware('can:roles.create')
            ->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])
            ->middleware('can:roles.create')
            ->name('roles.store');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])
            ->middleware('can:roles.update')
            ->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])
            ->middleware('can:roles.update')
            ->name('roles.update');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('can:roles.delete')
            ->name('roles.destroy');

        // Permissions
        Route::get('permissions', [PermissionController::class, 'index'])
            ->middleware('can:permissions.view')
            ->name('permissions.index');
        Route::get('permissions/create', [PermissionController::class, 'create'])
            ->middleware('can:permissions.create')
            ->name('permissions.create');
        Route::post('permissions', [PermissionController::class, 'store'])
            ->middleware('can:permissions.create')
            ->name('permissions.store');
        Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])
            ->middleware('can:permissions.update')
            ->name('permissions.edit');
        Route::put('permissions/{permission}', [PermissionController::class, 'update'])
            ->middleware('can:permissions.update')
            ->name('permissions.update');
        Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])
            ->middleware('can:permissions.delete')
            ->name('permissions.destroy');
    });
});
