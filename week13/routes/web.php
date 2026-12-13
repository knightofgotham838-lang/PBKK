<?php

use App\Http\Controllers\StudioHaloController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudioHaloController::class, 'poster'])->name('studio.poster');

Route::get('/sapa/{nama?}', [StudioHaloController::class, 'card'])->name('studio.card');
Route::get('/hello/{nama?}', [StudioHaloController::class, 'card'])->name('studio.hello');

Route::get('/hello.txt', [StudioHaloController::class, 'plainText'])->name('studio.plain');
Route::get('/sapa/{nama}/text', [StudioHaloController::class, 'plainText'])->name('studio.card.plain');
