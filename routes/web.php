<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;

// Route untuk halaman utama portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');

// Route baru untuk memproses form Kirim Pesan
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');