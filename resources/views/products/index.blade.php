@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Daftar Produk</h1>
    <a href="{{ route('products.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
        + Tambah Produk
    </a>
</div>

@if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden">
                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-6xl">💄</span>
                    </div>
                @endif

                <div class="p-4">
                    <span class="text-xs bg-pink-100 text-pink-800 px-2 py-1 rounded">
                        {{ $product->category->name ?? '-' }}
                    </span>

                    <h3 class="text-xl font-bold mt-2 mb-2">{{ $product->name }}</h3>

                    @if($product->description)
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 80) }}</p>
                    @endif

                    <div class="flex justify-between items-center mb-3">
                        <span class="text-2xl font-bold text-pink-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-600">
                            Stock: <span class="font-bold">{{ $product->stock }}</span>
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('products.edit', $product) }}" 
                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-sm">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
        Belum ada produk. <a href="{{ route('products.create') }}" class="text-pink-600 hover:underline">Tambah produk baru</a>
    </div>
@endif
@endsection
