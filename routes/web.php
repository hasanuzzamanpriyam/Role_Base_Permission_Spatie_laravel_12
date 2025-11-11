<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


// ======================================================
// USER MANAGEMENT
// ======================================================
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    // All roles can view user list
    Route::get('users', [UserController::class, 'index'])
        ->middleware('role:super-admin|admin|user')
        ->name('users');

    // Only admin and super-admin can create/edit/delete
    Route::middleware(['role:super-admin|admin'])->group(function () {
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::get('users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::post('users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});


// ======================================================
// ROLE & PERMISSION MANAGEMENT
// ======================================================
Route::middleware([
    'auth:sanctum',
    'verified',
    // allow super-admin OR anyone who has any role/permission management permission
    'role_or_permission:super-admin|role-list|role-create|role-show|role-update|role-delete|permission-list|permission-create|permission-show|permission-update|permission-delete',
])->group(function () {

    // Roles
    Route::get('roles', [RoleController::class, 'index'])->name('roles');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::post('roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Permissions
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('permissions/{id}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

    // Role-Permission Sync
    Route::get('role-permissions', [PermissionController::class, 'rolePermissions'])->name('role.permissions');
    Route::post('sync-role-permissions', [PermissionController::class, 'syncRolePermissions'])->name('sync.role-permissions');
});
