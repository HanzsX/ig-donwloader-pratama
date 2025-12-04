<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InstagramController;

Route::get('/', [InstagramController::class, 'index'])->name('home');
Route::post('/download', [InstagramController::class, 'download'])->name('download');
