<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Category Routes
Route::resource('categories', CategoryController::class);

// Product Routes
Route::resource('products', ProductController::class);

// Order Routes
Route::resource('orders', OrderController::class);

// Customer Routes
Route::resource('customers', CustomerController::class);

// URoute
Route::get('/', function () {
    return view('welcome', [
        'totalCategories' => Category::count(),
        'totalProducts' => Product::count(),
        'totalCustomers' => Customer::count(),
        'totalOrders' => Order::count(),
    ]);
})->name('home');