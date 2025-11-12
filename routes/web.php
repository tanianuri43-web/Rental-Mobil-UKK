<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CarController;

// Route untuk Home Page
Route::get('/', function () {
    // Akan me-load file Blade yang ada di 'resources/views/welcome.blade.php'
    return view('welcome'); 
});

// Route-route placeholder lainnya yang ada di Navbar
// Jika Anda belum membuat file Blade untuk ini, mereka akan menghasilkan error 404
// Sebaiknya buat file kosong dulu (e.g., about-us.blade.php) atau arahkan ke 'welcome' sementara.

Route::get('/about-us', function () {
    return view('about-us'); 
});

Route::get('/vision-mission', function () {
    return view('vision-mission'); 
});

Route::get('/contact', function () {
    return view('contact'); 
});

// Route GET: Menampilkan form login
Route::get('/login', function () {
    return view('auth.login'); 
});

// Route POST: Memproses data login (menggunakan Controller yang baru dibuat)
// 1. Route GET: Menampilkan form login
Route::get('/login', function () {
    return view('auth.login'); 
})->name('login');

// 2. Route POST: Memproses pengiriman data login
Route::post('/login', [LoginController::class, 'authenticate']); 

// 3. Route Logout (Opsional)
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Route Admin (Harus diproteksi oleh middleware 'admin')
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/report', function () {
        return view('admin.general-report');
    })->name('admin.report'); 
    
    // Route lainnya...
    Route::get('/admin/dashboard', function () {
        return redirect()->route('admin.report');
    });
});

// Route User (Contoh)
Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard'); // Anda perlu membuat view ini
    });
});

Route::get('/book-now', function () {
    return view('booking'); // Halaman pemesanan mobil
});

// Route untuk Detail Mobil (Menerima parameter {id})
Route::get('/car/{id}', function ($id) {
    // Di sini, Anda akan mengambil data mobil berdasarkan ID dari database.
    // Untuk front-end sementara, kita hanya menampilkan view:
    return view('detail', ['car_id' => $id]); 
});

// Route untuk Halaman Pesanan
Route::get('/order/{car_id}', function ($car_id) {
    // Di sini, Anda akan menggunakan $car_id untuk mengambil detail mobil.
    // Sementara, kita hanya menampilkan view order:
    return view('order', ['car_id' => $car_id]); 
});

// Route untuk Halaman Pesanan
Route::post('/process-order', function () {
    // Logika pemrosesan pembayaran akan ada di sini
    // Setelah pembayaran dianggap berhasil/diterima, user diarahkan ke struk.
    return view('receipt'); 
});

// Route untuk Halaman Riwayat Pesanan
Route::get('/history', function () {
    // Di aplikasi nyata, Anda akan mengambil data dari database di sini.
    return view('history');
});

Route::middleware(['auth', 'admin'])->group(function () {
    // ... route admin lainnya ...
    
    // Route untuk daftar dan edit mobil
    Route::get('/admin/edit-car', function () {
        // Di sini Anda akan mengambil data mobil dari database
        return view('admin.edit-existing-car');
    })->name('admin.edit-car');

    // Route untuk menghapus (back-end)
    Route::delete('/admin/delete-car/{id}', [CarController::class, 'destroy'])->name('admin.delete-car');
    
    // Route untuk form edit mobil tertentu (detail)
    Route::get('/admin/edit-car/{id}', [CarController::class, 'edit'])->name('admin.edit-car-form');
});

Route::get('/contact', function () {
    return "<h1>Halaman Kontak (Placeholder)</h1>";
})->name('contact');

// Route untuk Halaman Admin Edit (Di bawah Contact)
Route::get('/admin/edit-car', function () {
    return view('admin.edit');
})->name('admin.edit');