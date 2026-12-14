<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\FasilitasAreaController;
use App\Http\Controllers\auth\LoginController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

// Route Koordinator
// Buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

//Kategori
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

//Member
Route::get('/member', [MemberController::class, 'index'])->name('member.index');
Route::get('/member/create', [MemberController::class, 'create'])->name('member.create');
Route::post('/member', [MemberController::class, 'store'])->name('member.store');
Route::get('/member/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
Route::get('/profil/{id}/show', [MemberController::class, 'profil'])->name('member.profil');
Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');

//Peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
Route::post('/peminjaman/{id}/checkout', [PeminjamanController::class, 'checkout'])->name('peminjaman.checkout');

Route::get('/peminjaman/export', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.export');


//Denda
Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
Route::get('/denda/create', [DendaController::class, 'create'])->name('denda.create');
Route::post('/denda', [DendaController::class, 'store'])->name('denda.store');
Route::get('/denda/{id}/edit', [DendaController::class, 'edit'])->name('denda.edit');
Route::put('/denda/{id}', [DendaController::class, 'update'])->name('denda.update');
Route::delete('/denda/{id}', [DendaController::class, 'destroy'])->name('denda.destroy');
Route::post('/denda/{id}/bayar', [DendaController::class, 'bayar'])->name('denda.bayar');


//fasilitas area
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('fasilitas-area', FasilitasAreaController::class)->except('show');

    Route::post('fasilitas-area/{fasilitas_area}/pinjam', [FasilitasAreaController::class, 'pinjam'])
        ->name('fasilitas-area.pinjam');

    Route::post('fasilitas-area/{fasilitas_area}/selesai', [FasilitasAreaController::class, 'selesai'])
        ->name('fasilitas-area.selesai');

Route::get('/api/fasilitas-area', function () {
    return \App\Models\FasilitasArea::all();
});
});



