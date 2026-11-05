<?php

use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Beranda');
})->name('home');

Route::get('/tentang-kami', function () {
    return Inertia::render('TentangKami');
})->name('about');
