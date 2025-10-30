<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\QrCodeController;

// Login routes - Home is login
Route::get('/wel', function () {
    return view('welcome');
});
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes - need authentication
Route::middleware('auth')->group(function () {
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::post('/pinjam/{id}', [PeminjamanController::class, 'store'])->name('pinjam.store');
    
    // Peminjaman routes
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
});

// Admin routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/buku', [AdminController::class, 'manageBuku'])->name('admin.buku');
    Route::get('/admin/buku/count', [AdminController::class, 'countBuku'])->name('admin.countBuku');
    Route::get('/admin/buku/create', [AdminController::class, 'createBuku'])->name('admin.buku.create');
    Route::post('/admin/buku', [AdminController::class, 'storeBuku'])->name('admin.buku.store');
    Route::get('/admin/buku/{id}/edit', [AdminController::class, 'editBuku'])->name('admin.buku.edit');
    Route::put('/admin/buku/{id}', [AdminController::class, 'updateBuku'])->name('admin.buku.update');
    Route::delete('/admin/buku/{id}', [AdminController::class, 'deleteBuku'])->name('admin.buku.delete');

    Route::get('/admin/user', [AdminController::class, 'manageUser'])->name('admin.user');
    Route::get('/admin/user/create', [AdminController::class, 'createUser'])->name('admin.user.create');
    Route::post('/admin/user', [AdminController::class, 'storeUser'])->name('admin.user.store');
    Route::get('/admin/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
    Route::put('/admin/user/{id}', [AdminController::class, 'updateUser'])->name('admin.user.update');
    Route::delete('/admin/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
    Route::get('/admin/user/qrcodes/download', [QrCodeController::class, 'downloadAllUserQR'])->name('admin.user.qrcodes.download');
    Route::get('/admin/user/{id}/qr', [QrCodeController::class, 'showQR'])->name('admin.user.qr.show');

    // Kategori routes
    Route::get('/admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori.index');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.delete');
});

// Create admin (temporary route for testing)
Route::get('/create-admin', [LoginController::class, 'createAdmin']);
