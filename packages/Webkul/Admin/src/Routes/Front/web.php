<?php

use Illuminate\Support\Facades\Route;

/**
 * Home routes.
 */
Route::get('/', function () {
    return redirect()->route('web.home.index');
})->name('krayin.home');

Route::get('/'.config('app.admin_path', 'admin'), function () {
    return redirect()->route('admin.session.create');
});
