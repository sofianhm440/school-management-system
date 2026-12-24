<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/profil', 'public.profile')->name('profile');
Route::view('/akademik', 'public.academic')->name('akademik');
Route::view('/berita', 'public.news')->name('berita');
Route::view('/berita/detail', 'public.news-detail')->name('news.detail');
Route::view('/galeri', 'public.gallery')->name('gallery');
Route::view('/kontak', 'public.contact')->name('contact');
Route::view('/ppdb', 'public.ppdb')->name('ppdb');

Route::middleware([
    'auth',
    'verified',
    'role:super_admin,admin_sekolah,kepala_sekolah,guru,siswa,orang_tua',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';