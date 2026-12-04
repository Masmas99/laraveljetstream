<?php

use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\EmployeeController;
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
        // Chat
        Route::get('chat', [ChatController::class, 'index'])
            ->middleware('can:chat.view')
            ->name('chat.index');
        Route::get('chat/conversations', [ChatController::class, 'conversations'])
            ->middleware('can:chat.view')
            ->name('chat.conversations');
        Route::post('chat/conversations', [ChatController::class, 'start'])
            ->middleware('can:chat.view')
            ->name('chat.start');
        Route::get('chat/users', [ChatController::class, 'users'])
            ->middleware('can:chat.view')
            ->name('chat.users');
        Route::get('chat/{conversation}/messages', [ChatController::class, 'messages'])
            ->middleware('can:chat.view')
            ->name('chat.messages');
        Route::post('chat/{conversation}/messages', [ChatController::class, 'storeMessage'])
            ->middleware('can:chat.send')
            ->name('chat.messages.store');
        Route::post('chat/{conversation}/read', [ChatController::class, 'markRead'])
            ->middleware('can:chat.view')
            ->name('chat.read');

        // Employees
        Route::get('employees', [EmployeeController::class, 'index'])
            ->middleware('can:employees.view')
            ->name('employees.index');
        Route::get('employees/data', [EmployeeController::class, 'data'])
            ->middleware('can:employees.view')
            ->name('employees.data');
        Route::get('employees/create', [EmployeeController::class, 'create'])
            ->middleware('can:employees.create')
            ->name('employees.create');
        Route::post('employees', [EmployeeController::class, 'store'])
            ->middleware('can:employees.create')
            ->name('employees.store');
        Route::get('employees/{employee}/edit', [EmployeeController::class, 'edit'])
            ->middleware('can:employees.update')
            ->name('employees.edit');
        Route::put('employees/{employee}', [EmployeeController::class, 'update'])
            ->middleware('can:employees.update')
            ->name('employees.update');
        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])
            ->middleware('can:employees.delete')
            ->name('employees.destroy');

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
