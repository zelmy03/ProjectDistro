<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin Distro',
            'email' => 'admin@distro.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Admin No. 1, Jakarta'
        ]);

        // Create customer user
        User::create([
            'name' => 'Customer Example',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '081298765432',
            'address' => 'Jl. Customer No. 2, Bandung'
        ]);

        // Create categories (TANPA JAKET KULIT)
        $categories = [
            ['name' => 'Baju', 'slug' => 'baju', 'description' => 'Baju distro berbagai model dan ukuran'],
            ['name' => 'Hoodie', 'slug' => 'hoodie', 'description' => 'Hoodie comfortable dengan design trendy'],
            ['name' => 'Topi', 'slug' => 'topi', 'description' => 'Topi distro berbagai style'],
            ['name' => 'Celana', 'slug' => 'celana', 'description' => 'Celana casual dan jeans'],
            ['name' => 'Jaket', 'slug' => 'jaket', 'description' => 'Jaket distro berbagai model'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products sesuai data kamu
        $products = [
            // BAJU - 175k
            [
                'name' => 'T-Shirt Basic',
                'slug' => 't-shirt-basic',
                'description' => 'T-shirt basic dengan bahan cotton combed 30s, nyaman dipakai sehari-hari',
                'price' => 175000,
                'stock' => 50,
                'category_id' => 1, // Baju
                'image' => 'products/tshirt-basic.jpg',
                'sizes' => json_encode(['S', 'M', 'L', 'XL'])
            ],

            // HOODIE - 350k
            [
                'name' => 'Hoodie Distro Premium',
                'slug' => 'hoodie-distro-premium',
                'description' => 'Hoodie distro dengan bahan premium, nyaman dan stylish',
                'price' => 350000,
                'stock' => 25,
                'category_id' => 2, // Hoodie
                'image' => 'products/hoodie-premium.jpg',
                'sizes' => json_encode(['M', 'L', 'XL'])
            ],

            // TOPI - 100k
            [
                'name' => 'Topi Snapback Distro',
                'slug' => 'topi-snapback-distro',
                'description' => 'Topi snapback dengan logo distro, adjustable dan trendy',
                'price' => 100000,
                'stock' => 40,
                'category_id' => 3, // Topi
                'image' => 'products/topi-snapback.jpg',
                'sizes' => json_encode(['Adjustable'])
            ],

            // CELANA CARPENTER - 350k
            [
                'name' => 'Celana Carpenter',
                'slug' => 'celana-carpenter',
                'description' => 'Celana carpenter style dengan bahan denim tebal, cocok untuk casual look',
                'price' => 350000,
                'stock' => 20,
                'category_id' => 4, // Celana
                'image' => 'products/celana-carpenter.jpg',
                'sizes' => json_encode(['28', '30', '32', '34'])
            ],

            // CELANA JORTS - 275k
            [
                'name' => 'Celana Jorts',
                'slug' => 'celana-jorts',
                'description' => 'Celana jorts (jeans shorts) dengan potongan trendy, perfect untuk summer look',
                'price' => 275000,
                'stock' => 30,
                'category_id' => 4, // Celana
                'image' => 'products/celana-jorts.jpg',
                'sizes' => json_encode(['28', '30', '32'])
            ],

            // JAKET WORK - 350k
            [
                'name' => 'Work Jacket',
                'slug' => 'work-jacket',
                'description' => 'Work jacket dengan design vintage, bahan canvas yang kuat dan durable',
                'price' => 350000,
                'stock' => 15,
                'category_id' => 5, // Jaket
                'image' => 'products/work-jacket.jpg',
                'sizes' => json_encode(['S', 'M', 'L', 'XL'])
            ],

            // HOODIE SECOND - 350k
            [
                'name' => 'Hoodie Zip Black',
                'slug' => 'hoodie-zip-black',
                'description' => 'Hoodie dengan resleting, praktis dan stylish, warna hitam premium',
                'price' => 350000,
                'stock' => 18,
                'category_id' => 2, // Hoodie
                'image' => 'products/hoodie-zip.jpg',
                'sizes' => json_encode(['S', 'M', 'L'])
            ],

            // BAJU SECOND - 175k
            [
                'name' => 'T-Shirt Graphic',
                'slug' => 't-shirt-graphic',
                'description' => 'T-shirt dengan graphic design exclusive, limited edition',
                'price' => 175000,
                'stock' => 35,
                'category_id' => 1, // Baju
                'image' => 'products/tshirt-graphic.jpg',
                'sizes' => json_encode(['S', 'M', 'L', 'XL'])
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@distro.com / password123');
        $this->command->info('Customer Login: customer@example.com / password123');
        $this->command->info('Products updated with new prices!');
    }
}