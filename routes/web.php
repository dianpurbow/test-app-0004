<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController; 

// --- ROUTE UNTUK PAGES UTAMA (MENGGUNAKAN LAYOUT MASTER) ---

Route::get('/', function () {
    // Memanggil resources/views/pages/home.blade.php
    return view('pages.home'); 
})->name('home');

Route::get('/about', function () {
    // Memanggil resources/views/pages/about.blade.php
    return view('pages.about'); 
})->name('about');

Route::get('/contact', function () {
    // Memanggil resources/views/pages/contact.blade.php
    return view('pages.contact'); 
})->name('contact');

// -------------------------------------------------------------

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Route CRUD Mahasiswa yang aman
    Route::resource('mahasiswa', MahasiswaController::class);
});

require __DIR__.'/auth.php';