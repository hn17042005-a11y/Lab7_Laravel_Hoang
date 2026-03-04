<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Route bài 1 (giữ nguyên)
Route::get('/', [HomeController::class, 'index']);

// --- THÊM ROUTE BÀI 2 ---
Route::get('/products', [HomeController::class, 'products']);
// Bài 3: Test Master Layout
Route::view('/home', 'home');
Route::view('/contact', 'contact');
//bài 4
Route::get('/bang-cuu-chuong/{n}', [HomeController::class, 'multiplication']);