<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Toko Kosmetik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-pink-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold">💄 Toko Kosmetik</a>
                <div class="space-x-4">
                    <a href="{{ route('home') }}" class="hover:text-pink-200">Beranda</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-pink-200">Kategori</a>
                    <a href="{{ route('products.index') }}" class="hover:text-pink-200">Produk</a>
                    <a href="{{ route('customers.index') }}" class="hover:text-pink-200">Customer</a>
                    <a href="{{ route('orders.index') }}" class="hover:text-pink-200">Pesanan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

</body>
</html>