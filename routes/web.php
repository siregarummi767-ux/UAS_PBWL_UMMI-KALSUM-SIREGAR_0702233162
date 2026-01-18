<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

// ================== PUBLIC ==================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/kategori', [ProductController::class, 'kategori']);
Route::get('/transaksi/{id}', [TransactionController::class, 'create']);
Route::post('/transaksi', [TransactionController::class, 'store']);

// ================== AUTH ==================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerProcess']);

Route::get('/logout', [AuthController::class, 'logout']);

// ================== ADMIN (LOGIN WAJIB) ==================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    // PRODUK
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // PESANAN
    Route::get('/pesanan', [OrderController::class, 'index']);
    Route::get('/pesanan/create', [OrderController::class, 'create']);
    Route::post('/pesanan', [OrderController::class, 'store']);
});

//================= USER ==================//
Route::get('/users', [UserController::class, 'index']);


