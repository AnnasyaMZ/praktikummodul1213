<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\VariantController;

Route::get('/', function () {
    return view('welcome');
});

// --- ROUTE AUTENTIKASI (LOGIN, LOGOUT, REGISTER) ---

// 1. Route Login
Route::get('/login', function () {
    if (Auth::check()) return redirect('/products'); // Jika sudah login, lempar ke products
    return view('login');
})->name('login');

Route::post('/login', [SiteController::class, 'auth']);

// 2. Route Logout (Disarankan pakai POST, tapi kita ikuti kode Anda yang pakai GET/Route biasa)
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// 3. Route Register (Tampilan Form)
Route::get('/register', function () {
    if (Auth::check()) return redirect('/products');
    return view('register');
})->name('register');

// 4. Route Register (Proses Simpan Data User Baru)
Route::post('/register', function (Request $request) {
    // Validasi input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
    ]);

    // Simpan ke database (password wajib di-Hash agar aman)
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Langsung login otomatis setelah daftar
    Auth::login($user);

    // Bawa ke halaman produk
    return redirect('/products')->with('success', 'Registrasi berhasil! Selamat datang.');
});


Route::resource('products', ProductController::class)->middleware('auth');
Route::resource('variants', VariantController::class)->middleware('auth');