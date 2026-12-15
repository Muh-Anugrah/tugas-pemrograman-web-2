<?php

use App\Http\Controllers\MusicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/music', [MusicController::class, 'index'])->name('music.index');
Route::get('/music/create', [MusicController::class, 'create'])->name('music.create');
Route::post('/music/store', [MusicController::class, 'store'])->name('music.store');
Route::get('/music/{music}/edit', [MusicController::class, 'edit'])->name('music.edit');
Route::post('/music/{music}/update', [MusicController::class, 'update'])->name('music.update');
Route::delete('/music/{music}', [MusicController::class, 'destroy'])->name('music.destroy');