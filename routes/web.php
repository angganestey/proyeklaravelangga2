<?php

use Illuminate\Support\Facades\Route;
// Pastikan memanggil Controller yang sudah kamu buat
use App\Http\Controllers\KurikulumControllerAngga;
use App\Http\Controllers\KelasControllerAngga;
use App\Http\Controllers\JadwalControllerAngga;
use App\Http\Controllers\NilaiControllerAngga;

Route::get('/', function () {
    return view('welcome');
});

// Jalur (URL) untuk masing-masing tabel UTS
Route::get('/kurikulum', [KurikulumControllerAngga::class, 'index']);
Route::get('/kelas', [KelasControllerAngga::class, 'index']);
Route::get('/jadwal', [JadwalControllerAngga::class, 'index']);
Route::get('/nilai', [NilaiControllerAngga::class, 'index']);