<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AnnouncementController;
use App\Models\Product;
use App\Models\Announcement;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman Utama (Langsung ke Homepage tanpa wajib Login)
Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $user = Auth::user();
    $products = Product::latest()->get();
    $announcements = Announcement::latest()->get();
    $orders = $user
        ? Order::with('product')->where('user_id', $user->id)->latest()->get()
        : collect();

    return view('pembeli.dashboard', compact('user', 'products', 'announcements', 'orders'));
})->name('home');

// Pengalihan Dashboard Berdasarkan Role setelah Login
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Route Khusus Pembeli
Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('home'))->name('dashboard');
    Route::post('/order', [PembeliController::class, 'storeOrder'])->name('order.store');
    Route::post('/order/{id}/bayar', [PembeliController::class, 'konfirmasiPembayaran'])->name('order.bayar');
});

// Route Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/verifikasi-akun/{id}', [AdminController::class, 'verifikasiAkun'])->name('verifikasi.akun');
    Route::delete('/hapus-akun/{id}', [AdminController::class, 'hapusAkun'])->name('hapus.akun');
    Route::patch('/verifikasi-pesanan/{id}', [AdminController::class, 'verifikasiPesanan'])->name('verifikasi.pesanan');
    Route::patch('/verifikasi-pembayaran/{id}', [AdminController::class, 'verifikasiPembayaran'])->name('verifikasi.pembayaran');

    Route::resource('products', ProductController::class)->only(['store', 'update', 'destroy']);
    Route::resource('announcements', AnnouncementController::class)->only(['store', 'update', 'destroy']);
    Route::post('/welcome-banner', [AnnouncementController::class, 'updateWelcomeBanner'])->name('welcome-banner.update');
    Route::delete('/welcome-banner', [AnnouncementController::class, 'destroyWelcomeBanner'])->name('welcome-banner.destroy');
});

// Route Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';