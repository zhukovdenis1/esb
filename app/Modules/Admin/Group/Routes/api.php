<?php

use App\Modules\Admin\Group\Http\Controllers\EducationProfileController;
use App\Modules\Admin\Group\Http\Controllers\GroupController;
use App\Modules\Admin\Group\Http\Controllers\SpecialtyController;
use App\Modules\Admin\Group\Http\Controllers\FacultyController;
use Illuminate\Support\Facades\Route;

Route::controller(GroupController::class)
    ->prefix('groups')
    ->name('groups.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{group}', 'show')->name('show');
        Route::put('/{group}', 'update')->name('update');
        Route::delete('/{group}', 'destroy')->name('destroy');
    });

Route::controller(SpecialtyController::class)
    ->prefix('specialties')
    ->name('specialties.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{specialty}', 'show')->name('show');
        Route::put('/{specialty}', 'update')->name('update');
        Route::delete('/{specialty}', 'destroy')->name('destroy');
    });

Route::controller(FacultyController::class)
    ->prefix('faculties')
    ->name('faculties.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{faculty}', 'show')->name('show');
        Route::put('/{faculty}', 'update')->name('update');
        Route::delete('/{faculty}', 'destroy')->name('destroy');
    });

Route::controller(EducationProfileController::class)
    ->prefix('education-profiles')
    ->name('education_profiles.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{education_profile}', 'show')->name('show');
        Route::put('/{education_profile}', 'update')->name('update');
        Route::delete('/{education_profile}', 'destroy')->name('destroy');
    });

