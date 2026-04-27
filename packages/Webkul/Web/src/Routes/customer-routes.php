<?php

use Illuminate\Support\Facades\Route;
use Webkul\Web\Http\Controllers\EmployeeSessionController;

/**
 * Employee auth routes for web package.
 */
Route::controller(EmployeeSessionController::class)
    ->prefix('employee')
    ->group(function () {
        Route::get('login', 'create')
            ->middleware('guest:employee')
            ->name('employee.session.create');

        Route::post('login', 'store')
            ->middleware('guest:employee')
            ->name('employee.session.store');

        Route::delete('logout', 'destroy')
            ->middleware('auth:employee')
            ->name('employee.session.destroy');
    });
