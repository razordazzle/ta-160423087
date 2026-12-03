<?php

use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\RekomendasiRuteController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CariRekomendasiController;
use App\Http\Controllers\AkunController;

Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/cari-rekomendasi/lokasi',[CariRekomendasiController::class,'lokasiForm'])->name('cari-rekomendasi.lokasi');
Route::post('/cari-rekomendasi/lokasi',[CariRekomendasiController::class,'lokasiStore'])->name('cari-rekomendasi.lokasi.store');
Route::get('/cari-rekomendasi/lokasi/saran',[CariRekomendasiController::class,'saranLokasi'])->name('cari-rekomendasi.lokasi.saran')->middleware('throttle:60,1');

Route::get('/cari-rekomendasi/preferensi',[CariRekomendasiController::class,'preferensiForm'])->name('cari-rekomendasi.preferensi');
Route::post('/cari-rekomendasi/preferensi',[CariRekomendasiController::class,'preferensiStore'])->name('cari-rekomendasi.preferensi.store');

Route::get('/cari-rekomendasi/fasilitas',[CariRekomendasiController::class,'fasilitasForm'])->name('cari-rekomendasi.fasilitas');
Route::post('/cari-rekomendasi/fasilitas',[CariRekomendasiController::class,'fasilitasStore'])->name('cari-rekomendasi.fasilitas.store');
Route::get('/cari-rekomendasi/perbandingan',[CariRekomendasiController::class,'perbandinganForm'])->name('cari-rekomendasi.perbandingan');
Route::post('/cari-rekomendasi/perbandingan',[CariRekomendasiController::class,'perbandinganStore'])->name('cari-rekomendasi.perbandingan.store');

Route::get('/cari-rekomendasi/hasil',[CariRekomendasiController::class,'hasilShow'])->name('cari-rekomendasi.hasil');

Route::get('/wishlist',[WishlistController::class,'index'])->name('wishlist.index');
Route::delete('/wishlist/{destinasi}',[WishlistController::class,'hapus'])->name('wishlist.hapus');
Route::get('/rekomendasi-rute',[RekomendasiRuteController::class,'index'])->name('rekomendasi-rute.index');

Route::get('/registrasi',[RegistrasiController::class,'form'])->name('registrasi.form');
Route::post('/registrasi',[RegistrasiController::class,'store'])->name('registrasi.store');
Route::get('/login',[LoginController::class,'form'])->name('login.form');
Route::post('/login',[LoginController::class,'store'])->name('login.store');

Route::get('/destinasi',[DestinasiController::class,'index'])->name('destinasi.index');
Route::get('/destinasi/{destinasi}',[DestinasiController::class,'show'])->name('destinasi.show');

Route::post('/wishlist/toggle/{destinasi}',[WishlistController::class,'toggle'])->name('wishlist.toggle');

Route::post('/logout',[LoginController::class,'logout'])->name('logout');

Route::get('/akun',[AkunController::class,'index'])->name('akun.index');
Route::put('/akun',[AkunController::class,'update'])->name('akun.update');
Route::get('/akun/riwayat/{pencarian}',[AkunController::class,'bukaRiwayat'])->name('akun.riwayat.buka');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function(){
    Route::get('/',[\App\Http\Controllers\Admin\DashboardController::class,'index'])->name('dashboard');

    Route::get('/destinasi',[\App\Http\Controllers\Admin\DestinasiController::class,'index'])->name('destinasi.index');
    Route::get('/destinasi/tambah',[\App\Http\Controllers\Admin\DestinasiController::class,'create'])->name('destinasi.create');
    Route::post('/destinasi',[\App\Http\Controllers\Admin\DestinasiController::class,'store'])->name('destinasi.store');
    Route::get('/destinasi/{destinasi}/ubah',[\App\Http\Controllers\Admin\DestinasiController::class,'edit'])->name('destinasi.edit');
    Route::put('/destinasi/{destinasi}',[\App\Http\Controllers\Admin\DestinasiController::class,'update'])->name('destinasi.update');
    Route::get('/destinasi/sampah',[\App\Http\Controllers\Admin\DestinasiController::class,'sampah'])->name('destinasi.sampah');
    Route::patch('/destinasi/{destinasi}/pulihkan',[\App\Http\Controllers\Admin\DestinasiController::class,'pulihkan'])->name('destinasi.pulihkan')->withTrashed();
    Route::delete('/destinasi/{destinasi}',[\App\Http\Controllers\Admin\DestinasiController::class,'destroy'])->name('destinasi.destroy');

    Route::get('/kategori',[\App\Http\Controllers\Admin\KategoriController::class,'index'])->name('kategori.index');
    Route::post('/kategori',[\App\Http\Controllers\Admin\KategoriController::class,'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}',[\App\Http\Controllers\Admin\KategoriController::class,'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}',[\App\Http\Controllers\Admin\KategoriController::class,'destroy'])->name('kategori.destroy');

    Route::get('/fasilitas',[\App\Http\Controllers\Admin\FasilitasController::class,'index'])->name('fasilitas.index');
    Route::post('/fasilitas',[\App\Http\Controllers\Admin\FasilitasController::class,'store'])->name('fasilitas.store');
    Route::put('/fasilitas/{fasilitas}',[\App\Http\Controllers\Admin\FasilitasController::class,'update'])->name('fasilitas.update');
    Route::get('/fasilitas/sampah',[\App\Http\Controllers\Admin\FasilitasController::class,'sampah'])->name('fasilitas.sampah');
    Route::patch('/fasilitas/{fasilitas}/pulihkan',[\App\Http\Controllers\Admin\FasilitasController::class,'pulihkan'])->name('fasilitas.pulihkan')->withTrashed();
    Route::delete('/fasilitas/{fasilitas}',[\App\Http\Controllers\Admin\FasilitasController::class,'destroy'])->name('fasilitas.destroy');
});
