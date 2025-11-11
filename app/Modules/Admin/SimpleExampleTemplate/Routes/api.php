<?php

use App\Modules\Admin\SimpleExampleTemplate\Http\Controllers\SimpleExampleController;
use Illuminate\Support\Facades\Route;

Route::controller(SimpleExampleController::class)
    ->prefix('simple-examples')
    ->name('simple_examples.')
    ->group(function () {
        Route::get('/', 'list')->name('list');
        Route::get('/search', 'search')->name('search');
        Route::post('/', 'store')->name('store');
        Route::get('/{simple_example}', 'show')->name('show');
        Route::put('/{simple_example}', 'update')->name('update');
        Route::delete('/{simple_example}', 'destroy')->name('destroy');
    }
);

