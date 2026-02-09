<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisSuratcontroller;
use App\Http\Controllers\SuratController; // Tambahkan ini
use App\Http\Controllers\HomeController;       // Tambahkan ini

Route::get('/', function () {
    return view('index');

    
});
Route::resource('jenis_surat', JenisSuratcontroller::class);
Route::post('/surat/preview', [SuratController::class, 'preview'])->name('surat.preview');
Route::resource('surat', SuratController::class);
