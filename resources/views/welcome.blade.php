@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="text-center">
    <h1 class="text-5xl font-bold text-pink-600 mb-4">Selamat Datang di Toko Kosmetik</h1>
    <p class="text-xl text-gray-600 mb-8">Temukan produk kecantikan terbaik untuk Anda</p>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-10 mb-16">

        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-2">📦</div>
            <h3 class="font-bold text-gray-800 text-lg">Kategori</h3>
            <p class="text-3xl font-extrabold text-pink-600">{{ $totalCategories }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-2">💄</div>
            <h3 class="font-bold text-gray-800 text-lg">Produk</h3>
            <p class="text-3xl font-extrabold text-pink-600">{{ $totalProducts }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-2">👤</div>
            <h3 class="font-bold text-gray-800 text-lg">Customer</h3>
            <p class="text-3xl font-extrabold text-pink-600">{{ $totalCustomers }}</p>
        </div>

        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <div class="text-4xl mb-2">🛒</div>
            <h3 class="font-bold text-gray-800 text-lg">Pesanan</h3>
            <p class="text-3xl font-extrabold text-pink-600">{{ $totalOrders }}</p>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
            <div class="text-4xl mb-4">📦</div>
            <h3 class="text-xl font-bold mb-2">Kategori</h3>
            <p class="text-gray-600 mb-4">Kelola kategori produk kosmetik</p>
            <a href="{{ route('categories.index') }}" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
                Lihat Kategori
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
            <div class="text-4xl mb-4">💄</div>
            <h3 class="text-xl font-bold mb-2">Produk</h3>
            <p class="text-gray-600 mb-4">Kelola produk kosmetik</p>
            <a href="{{ route('products.index') }}" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
                Lihat Produk
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition">
            <div class="text-4xl mb-4">🛒</div>
            <h3 class="text-xl font-bold mb-2">Pesanan</h3>
            <p class="text-gray-600 mb-4">Kelola pesanan pelanggan</p>
            <a href="{{ route('orders.index') }}" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
                Lihat Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
