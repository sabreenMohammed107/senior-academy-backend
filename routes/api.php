<?php

use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\HomeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');

    Route::get('certificates/verify', [CertificateController::class, 'verify'])->name('certificates.verify');
    Route::get('certificates/{code}', [CertificateController::class, 'show'])->name('certificates.show');
});
