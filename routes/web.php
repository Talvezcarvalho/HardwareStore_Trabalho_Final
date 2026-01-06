<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;



Route::get('/', function () {
    return view('welcome');
});

//auth routes
Route::get('/login', [AuthController::class, 'redirectToLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/register', [RegisterController::class, 'redirectToRegister'])->name('register');


//order routes
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

//product routes
Route::resource('products', ProductController::class)->only(['index','create','store','edit','update','destroy']);
Route::get('/store',  [ProductController::class, 'publicList'])->name('store');

//category routes
Route::resource('categories', CategoryController::class)->only(['index','create','store','edit','update','destroy']);

//report routes
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
Route::get('/reports/top-products', [ReportController::class, 'topProducts'])->name('reports.topProducts');
Route::get('/reports/by-customer', [ReportController::class, 'salesByCustomer'])->name('reports.byCustomer');
Route::get('/reports/by-payment', [ReportController::class, 'salesByPaymentMethod'])->name('reports.byPayment');
Route::get('/reports/revenue-category', [ReportController::class, 'revenueByCategory'])->name('reports.revenueCategory');
