<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/music', function () {
    return view('music.index', ['title' => 'Koleksi Musik']);
});

Route::get('/music/create', function () {
    return view('music.create', ['title' => 'Tambah Koleksi Musik']);
});