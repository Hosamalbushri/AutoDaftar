<?php

use Illuminate\Support\Facades\Route;
use Webkul\Web\Http\Controllers\HomeController;

Route::controller(HomeController::class)
    ->middleware('employee.auth')
    ->group(function () {
        Route::get('/web', 'index')->name('web.home.index');
    });
