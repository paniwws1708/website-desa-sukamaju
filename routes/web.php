<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/wilayah', [PublicController::class, 'wilayah'])->name('wilayah');
Route::get('/pemerintah-desa', [PublicController::class, 'pemerintah'])->name('pemerintah');
Route::get('/potensi-desa', [PublicController::class, 'potensi'])->name('potensi');
Route::get('/potensi/{potential:slug}', [PublicController::class, 'potensiDetail'])->name('potensi.show');
Route::get('/umkm', [PublicController::class, 'umkm'])->name('umkm');
Route::get('/berita', [PublicController::class, 'berita'])->name('berita.index');
Route::get('/berita/{post:slug}', [PublicController::class, 'beritaDetail'])->name('berita.show');
Route::get('/lokasi', [PublicController::class, 'lokasi'])->name('lokasi');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');
Route::post('/kontak/kirim-whatsapp', [PublicController::class, 'sendWhatsAppMessage'])
    ->middleware('throttle:10,1')
    ->name('kontak.whatsapp');
Route::post('/kritik-saran', [FeedbackController::class, 'store'])
    ->middleware('throttle:3,10')
    ->name('kritik.store');

Route::redirect('/login', '/admin/login')->name('login');
