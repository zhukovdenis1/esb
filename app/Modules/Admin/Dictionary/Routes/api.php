<?php

use App\Modules\Admin\Dictionary\Http\Controllers\AddressController;
use App\Modules\Admin\Dictionary\Http\Controllers\AnnounceTypeController;
use App\Modules\Admin\Dictionary\Http\Controllers\CabinetController;
use App\Modules\Admin\Dictionary\Http\Controllers\DisciplinePrefixController;
use App\Modules\Admin\Dictionary\Http\Controllers\EducationStandardController;
use App\Modules\Admin\Dictionary\Http\Controllers\PortfolioTypeController;
use App\Modules\Admin\Dictionary\Http\Controllers\PracticeTypeController;
use Illuminate\Support\Facades\Route;

Route::controller(AddressController::class)
    ->prefix('addresses')
    ->name('addresses.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{address}', 'show')->name('show');
        Route::put('/{address}', 'update')->name('update');
        Route::delete('/{address}', 'destroy')->name('destroy');
});

Route::controller(AnnounceTypeController::class)
    ->prefix('announce-types')
    ->name('announce_types.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{announce_type}', 'show')->name('show');
        Route::put('/{announce_type}', 'update')->name('update');
        Route::delete('/{announce_type}', 'destroy')->name('destroy');
});

Route::controller(CabinetController::class)
    ->prefix('cabinets')
    ->name('cabinets.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{cabinet}', 'show')->name('show');
        Route::put('/{cabinet}', 'update')->name('update');
        Route::delete('/{cabinet}', 'destroy')->name('destroy');
});

Route::controller(DisciplinePrefixController::class)
    ->prefix('discipline-prefixes')
    ->name('discipline_prefixes.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{discipline_prefix}', 'show')->name('show');
        Route::put('/{discipline_prefix}', 'update')->name('update');
        Route::delete('/{discipline_prefix}', 'destroy')->name('destroy');
});

Route::controller(EducationStandardController::class)
    ->prefix('education-standards')
    ->name('education_standards.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{education_standard}', 'show')->name('show');
        Route::put('/{education_standard}', 'update')->name('update');
        Route::delete('/{education_standard}', 'destroy')->name('destroy');
});

Route::controller(PortfolioTypeController::class)
    ->prefix('portfolio-types')
    ->name('portfolio_types.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{portfolio_type}', 'show')->name('show');
        Route::put('/{portfolio_type}', 'update')->name('update');
        Route::delete('/{portfolio_type}', 'destroy')->name('destroy');
});

Route::controller(PracticeTypeController::class)
    ->prefix('practice-types')
    ->name('practice_types.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{practice_type}', 'show')->name('show');
        Route::put('/{practice_type}', 'update')->name('update');
        Route::delete('/{practice_type}', 'destroy')->name('destroy');
});

