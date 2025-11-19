<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\InventarisController;




//admin

Route::get('/',[AuthController::class,'user'])->name('Appuser');
Route::get('/login',[AuthController::class,'index'])->name('login.index');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::get('/admin',[AuthController::class,'admin'])->name('admin');
Route::get('/tambah',[AuthController::class,'tambah'])->name('tambah');
Route::get('/sejarah',[AuthController::class,'sejarah'])->name('sejarah');
Route::get('/visimisi',[AuthController::class,'visimisi'])->name('visimisi');
Route::get('/siswauser',[AuthController::class,'siswauser'])->name('siswauser');
Route::get('/guruuser',[AuthController::class,'guruuser'])->name('guruuser');
Route::get('/pembayaranuser',[AuthController::class,'pembayaranuser'])->name('pembayaranuser');
Route::get('/pengeluaranuser',[AuthController::class,'pengeluaranuser'])->name('pengeluaranuser');
Route::get('/inventarisuser',[AuthController::class,'inventarisuser'])->name('inventarisuser');
Route::get('/selengkapnyauser',[AuthController::class,'selengkapnyauser'])->name('selengkapnyauser');


//route siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
Route::get('/tambah', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}/update', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');


//siswauser
Route::get('/siswauser', [SiswaController::class, 'siswauser'])->name('siswauser');







//guru
Route::get('/guru', [GuruController::class, 'index'])->name('guru');
Route::get('/guru/tambah', [GuruController::class, 'create'])->name('guru.create');
Route::post('/guru/store', [GuruController::class, 'store'])->name('guru.store');
Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
Route::put('/guru/{id}/update', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/{id}/hapus', [GuruController::class, 'destroy'])->name('guru.destroy');
//guruuser
Route::get('/guruuser', [GuruController::class, 'guruuser'])->name('guruuser');



//pembayaran
Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
Route::get('/pembayaran/{pembayaran}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
Route::put('/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])->name('pembayaran.update');
Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

//pembayaranuser
Route::get('/pembayaranuser', [PembayaranController::class, 'pembayaranuser'])->name('pembayaranuser');


//pengeluaran
Route::get('/pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran');
Route::get('/pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
Route::post('/pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
Route::get('/pengeluaran/{pengeluaran}/edit', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
Route::put('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
//pengeluaranuser
Route::get('/pengeluaranuser', [PengeluaranController::class, 'pengeluaranuser'])->name('pengeluaranuser');

//inventaris
Route::get('/inventaris', [InventarisController::class, 'index'])->name('inventaris');
Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('inventaris.create');
Route::post('/inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
Route::get('/inventaris/{inventaris}/edit', [InventarisController::class, 'edit'])->name('inventaris.edit');
Route::put('/inventaris/{inventaris}', [InventarisController::class, 'update'])->name('inventaris.update');
Route::delete('/inventaris/{inventaris}', [InventarisController::class, 'destroy'])->name('inventaris.destroy');
//inventarisuser
Route::get('/inventarisuser', [InventarisController::class, 'inventarisuser'])->name('inventarisuser');












