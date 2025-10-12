<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/toggle-theme', [AboutController::class, 'toggleTheme'])->name('about.toggleTheme');
Route::get('/set-language/{lang}', [AboutController::class, 'setLanguage'])->name('about.setLanguage');
Route::get('/about/download', [AboutController::class, 'download'])->name('about.download');

