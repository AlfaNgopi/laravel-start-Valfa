<?php

use App\Http\Controllers\Example\ExampleManyController;
use App\Http\Controllers\Example\ExampleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Settings;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

//alfay merubah sesuatu aku ubah lagi

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('api-token', [UserController::class, 'getApiToken'])->name('api-token');

    Route::get('settings/profile', [Settings\ProfileController::class, 'edit'])->name('settings.profile.edit');
    Route::put('settings/profile', [Settings\ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [Settings\ProfileController::class, 'destroy'])->name('settings.profile.destroy');
    Route::get('settings/password', [Settings\PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('settings/password', [Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('settings/appearance', [Settings\AppearanceController::class, 'edit'])->name('settings.appearance.edit');
    Route::put('settings/appearance', [Settings\AppearanceController::class, 'update'])->name('settings.appearance.update');

    // Roles Management - dengan permission check
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:view-roles');
    Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export')->middleware('permission:download-roles');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:create-roles');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:create-roles');
    Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('permission:show-roles');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:edit-roles');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:edit-roles');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:delete-roles');
    
    // Permissions Management - dengan permission check
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index')->middleware('permission:view-permissions');
    Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export')->middleware('permission:download-permissions');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create')->middleware('permission:create-permissions');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store')->middleware('permission:create-permissions');
    Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('permissions.show')->middleware('permission:show-permissions');
    Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit')->middleware('permission:edit-permissions');
    Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update')->middleware('permission:edit-permissions');
    Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy')->middleware('permission:delete-permissions');
    
    // Users Management - dengan permission check
    Route::get('users', [UserController::class, 'index'])->name('users.index')->middleware('permission:view-users');
    Route::get('users/export', [UserController::class, 'export'])->name('users.export')->middleware('permission:download-users');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')->middleware('permission:create-users');
    Route::post('users', [UserController::class, 'store'])->name('users.store')->middleware('permission:create-users');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show')->middleware('permission:show-users');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('permission:edit-users');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('permission:edit-users');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:delete-users');

    // Example Management - dengan permission check
    Route::get('examples', [ExampleController::class, 'index'])->name('example_models.index')->middleware('permission:view-example_models');
    Route::get('examples/indexTable', [ExampleController::class, 'indexTable'])->name('example_models.indexTable')->middleware('permission:view-example_models');
    Route::get('examples/export', [ExampleController::class, 'export'])->name('example_models.export')->middleware('permission:download-example_models');
    Route::get('examples/create', [ExampleController::class, 'create'])->name('example_models.create')->middleware('permission:create-example_models');
    Route::post('examples', [ExampleController::class, 'store'])->name('example_models.store')->middleware('permission:create-example_models');
    Route::get('examples/{example}', [ExampleController::class, 'show'])->name('example_models.show')->middleware('permission:show-example_models');
    Route::get('examples/{example}/edit', [ExampleController::class, 'edit'])->name('example_models.edit')->middleware('permission:edit-example_models');
    Route::put('examples/{example}', [ExampleController::class, 'update'])->name('example_models.update')->middleware('permission:edit-example_models');
    Route::delete('examples/{example}', [ExampleController::class, 'destroy'])->name('example_models.destroy')->middleware('permission:delete-example_models');

    // Example Many Management - dengan permission check
    Route::get('example-many', [ExampleManyController::class, 'index'])->name('example_many.index')->middleware('permission:view-example_many');
    Route::get('example-many/indexTable', [ExampleManyController::class, 'indexTable'])->name('example_many.indexTable')->middleware('permission:view-example_many');
    Route::get('example-many/export', [ExampleManyController::class, 'export'])->name('example_many.export')->middleware('permission:download-example_many');
    Route::get('example-many/create', [ExampleManyController::class, 'create'])->name('example_many.create')->middleware('permission:create-example_many');
    Route::post('example-many', [ExampleManyController::class, 'store'])->name('example_many.store')->middleware('permission:create-example_many');
    Route::get('example-many/{exampleMany}', [ExampleManyController::class, 'show'])->name('example_many.show')->middleware('permission:show-example_many');
    Route::get('example-many/{exampleMany}/edit', [ExampleManyController::class, 'edit'])->name('example_many.edit')->middleware('permission:edit-example_many');
    Route::put('example-many/{exampleMany}', [ExampleManyController::class, 'update'])->name('example_many.update')->middleware('permission:edit-example_many');
    Route::delete('example-many/{exampleMany}', [ExampleManyController::class, 'destroy'])->name('example_many.destroy')->middleware('permission:delete-example_many');
});

require __DIR__.'/auth.php';
