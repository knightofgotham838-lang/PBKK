<?php

use App\Http\Controllers\StudioHaloController;
use Illuminate\Support\Facades\Route;

Route::get('/hello', [StudioHaloController::class, 'apiHello'])->name('api.hello');
Route::get('/hello/{nama}', [StudioHaloController::class, 'apiHello'])->name('api.hello.personal');
Route::get('/languages', [StudioHaloController::class, 'apiLanguages'])->name('api.languages');
