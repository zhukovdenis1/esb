<?php

use App\Modules\Admin\Announce\Http\Controllers\AnnounceController;
use Illuminate\Support\Facades\Route;

Route::controller(AnnounceController::class)
    ->prefix('announces')
    ->name('announces.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::post('/', 'store')->name('store');
        Route::get('/{announce}', 'show')->name('show');
        Route::put('/{announce}', 'update')->name('update');
        Route::delete('/{announce}', 'destroy')->name('destroy');
});

