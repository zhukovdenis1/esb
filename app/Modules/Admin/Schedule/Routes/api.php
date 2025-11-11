<?php

use App\Modules\Admin\Schedule\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::controller(ScheduleController::class)
    ->prefix('schedule')
    ->name('schedule.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{schedule}', 'show')->name('show');
        Route::put('/{schedule}', 'update')->name('update');
        Route::delete('/{schedule}', 'destroy')->name('destroy');
});

