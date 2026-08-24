<?php

use Illuminate\Support\Facades\Route;

// Route untuk Halaman Beranda (Home)
Route::get('/', function () {
    return view('home');
});

// Route untuk Halaman Profil (Profile)
Route::get('/profile', function () {
    return view('profile');
});

// Route untuk Halaman Kontak
Route::get('/kontak', function () {
    return view('kontak');
});

// Route untuk Halaman Gallery
Route::get('/gallery', function () {
    return view('gallery');
});