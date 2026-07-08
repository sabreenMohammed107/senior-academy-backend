<?php

use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('site-content/{section}', [SiteContentController::class, 'edit'])->name('site-content.edit');
    Route::put('site-content/{section}', [SiteContentController::class, 'update'])->name('site-content.update');

    Route::middleware('permission:manage-certificates')->group(function () {
        Route::resource('certificates', CertificateController::class)->except(['show']);
    });

    Route::middleware('permission:manage-courses')->group(function () {
        Route::resource('courses', CourseController::class)->except(['show']);
    });

    Route::middleware('permission:manage-roles')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::resource('permissions', PermissionController::class)->only(['index', 'store', 'destroy']);
    });

    Route::middleware('permission:manage-users')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update']);
    });
});
