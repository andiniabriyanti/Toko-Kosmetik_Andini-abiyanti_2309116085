@extends('layouts.app')

@section('title', 'Edit Pesanan')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Pesanan</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Customer *</label>
                <select name="customer_id" 
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-500"
                        required>
                    <option value="">Pilih Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" 
                                {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} - {{ $customer->email }}
                        </option>
                    @endforeach
                </select>
                @error('customer_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Produk *</label>
                <select name="product_id" 
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-500"
                        required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" 
                                {{ old('product_id', $order->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Jumlah *</label>
                <input type="number" name="quantity" value="{{ old('quantity', $order->quantity) }}" min="1"
                       class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-500"
                       required>
                @error('quantity')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Status *</label>
                <select name="status" 
                        class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-500"
                        required>
                    <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('orders.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                    Batal
                </a>
                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded hover:bg-pink-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection