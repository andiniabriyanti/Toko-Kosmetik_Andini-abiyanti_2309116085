<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Categories
        $skincare = Category::create([
            'name' => 'Skincare',
            'description' => 'Produk perawatan kulit wajah dan tubuh'
        ]);

        $makeup = Category::create([
            'name' => 'Makeup',
            'description' => 'Produk makeup dan kosmetik'
        ]);

        $haircare = Category::create([
            'name' => 'Haircare',
            'description' => 'Produk perawatan rambut'
        ]);

        // Create Products
        Product::create([
            'category_id' => $skincare->id,
            'name' => 'Facial Foam Brightening',
            'description' => 'Pembersih wajah dengan formula brightening untuk kulit lebih cerah',
            'price' => 45000,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400'
        ]);

        Product::create([
            'category_id' => $skincare->id,
            'name' => 'Moisturizer SPF 30',
            'description' => 'Pelembab dengan perlindungan UV untuk kulit sehat',
            'price' => 85000,
            'stock' => 30,
            'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=400'
        ]);

        Product::create([
            'category_id' => $makeup->id,
            'name' => 'Lipstick Matte Long Lasting',
            'description' => 'Lipstik matte tahan lama dengan berbagai pilihan warna',
            'price' => 65000,
            'stock' => 100,
            'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=400'
        ]);

        Product::create([
            'category_id' => $makeup->id,
            'name' => 'Foundation Natural Finish',
            'description' => 'Foundation dengan hasil natural untuk semua jenis kulit',
            'price' => 150000,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400'
        ]);

        Product::create([
            'category_id' => $haircare->id,
            'name' => 'Hair Serum Anti Frizz',
            'description' => 'Serum rambut untuk menghaluskan dan mengatasi rambut kusut',
            'price' => 55000,
            'stock' => 60,
            'image' => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=400'
        ]);

        // Create Customers
        $customer1 = Customer::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 123, Jakarta'
        ]);

        $customer2 = Customer::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '082345678901',
            'address' => 'Jl. Gatot Subroto No. 45, Bandung'
        ]);

        $customer3 = Customer::create([
            'name' => 'Rina Wijaya',
            'email' => 'rina@example.com',
            'phone' => '083456789012',
            'address' => 'Jl. Ahmad Yani No. 78, Surabaya'
        ]);

        // Create Orders
        Order::create([
            'customer_id' => $customer1->id,
            'product_id' => 1,
            'quantity' => 2,
            'total_price' => 90000,
            'status' => 'completed'
        ]);

        Order::create([
            'customer_id' => $customer2->id,
            'product_id' => 3,
            'quantity' => 1,
            'total_price' => 65000,
            'status' => 'processing'
        ]);

        Order::create([
            'customer_id' => $customer3->id,
            'product_id' => 4,
            'quantity' => 1,
            'total_price' => 150000,
            'status' => 'pending'
        ]);
    }
}