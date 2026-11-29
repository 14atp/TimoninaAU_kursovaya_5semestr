<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebPresetController;


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return redirect()->route('web.presets.index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('presets', WebPresetController::class)->names('web.presets');
});