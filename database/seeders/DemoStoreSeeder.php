<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new LogicException('Demo accounts and catalog data must not be seeded in production.');
        }

        $users = [];

        foreach ([
            ['name' => 'Demo Customer', 'email' => 'customer@example.com', 'role' => 'customer', 'phone' => '09170000001'],
            ['name' => 'Demo Seller', 'email' => 'seller@example.com', 'role' => 'seller', 'phone' => '09170000002'],
            ['name' => 'Demo Seller Two', 'email' => 'seller2@example.com', 'role' => 'seller', 'phone' => '09170000003'],
            ['name' => 'Demo Administrator', 'email' => 'admin@example.com', 'role' => 'admin', 'phone' => '09170000004'],
            ['name' => 'Demo Courier', 'email' => 'courier@example.com', 'role' => 'courier', 'phone' => '09170000005'],
        ] as $attributes) {
            $users[$attributes['email']] = User::updateOrCreate(
                ['email' => $attributes['email']],
                [...$attributes, 'password' => 'password'],
            );
        }

        $categories = [];

        foreach ([
            'Electronics' => 'Everyday personal and computer electronics.',
            'Home and Kitchen' => 'Useful items for cooking and living spaces.',
            'Bags and Accessories' => 'Bags and practical daily accessories.',
            'Sports and Outdoors' => 'Gear for exercise and outdoor activities.',
            'Stationery' => 'Notebooks and desk essentials.',
        ] as $name => $description) {
            $category = Category::updateOrCreate(
                ['name' => $name],
                ['description' => $description],
            );

            $categories[$name] = $category->id;
        }

        foreach ([
            [
                'name' => 'Bluetooth Earbuds',
                'category' => 'Electronics',
                'seller' => 'seller@example.com',
                'description' => 'Comfortable wireless earbuds for music, calls, and everyday listening.',
                'image_path' => '/images/products/earbuds-900.webp',
                'price' => 1499.00,
                'stock_quantity' => 12,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'category' => 'Electronics',
                'seller' => 'seller@example.com',
                'description' => 'A compact mechanical keyboard for a tidy study or work desk.',
                'image_path' => '/images/products/keyboard-900.webp',
                'price' => 2799.00,
                'stock_quantity' => 8,
            ],
            [
                'name' => 'Everyday Backpack',
                'category' => 'Bags and Accessories',
                'seller' => 'seller@example.com',
                'description' => 'A lightweight backpack with room for books and daily essentials.',
                'image_path' => '/images/products/backpack-900.webp',
                'price' => 1299.00,
                'stock_quantity' => 15,
            ],
            [
                'name' => 'Pour-Over Coffee Set',
                'category' => 'Home and Kitchen',
                'seller' => 'seller@example.com',
                'description' => 'A simple ceramic dripper and cup set for home-brewed coffee.',
                'image_path' => '/images/products/coffee-set-900.webp',
                'price' => 899.00,
                'stock_quantity' => 10,
            ],
            [
                'name' => 'Stainless Steel Water Bottle',
                'category' => 'Sports and Outdoors',
                'seller' => 'seller2@example.com',
                'description' => 'A reusable bottle sized for commuting, classes, and workouts.',
                'image_path' => '/images/products/water-bottle-900.webp',
                'price' => 499.00,
                'stock_quantity' => 20,
            ],
            [
                'name' => 'Adjustable Desk Lamp',
                'category' => 'Home and Kitchen',
                'seller' => 'seller2@example.com',
                'description' => 'A compact adjustable lamp for reading and focused desk work.',
                'image_path' => '/images/products/desk-lamp-900.webp',
                'price' => 1099.00,
                'stock_quantity' => 7,
            ],
            [
                'name' => 'Running Waist Pack',
                'category' => 'Sports and Outdoors',
                'seller' => 'seller2@example.com',
                'description' => 'A lightweight waist pack for carrying small items on a run.',
                'image_path' => '/images/products/running-pack-900.webp',
                'price' => 699.00,
                'stock_quantity' => 9,
            ],
            [
                'name' => 'Notebook Set',
                'category' => 'Stationery',
                'seller' => 'seller2@example.com',
                'description' => 'A set of ruled notebooks for notes, planning, and sketches.',
                'image_path' => '/images/products/notebooks-900.webp',
                'price' => 249.00,
                'stock_quantity' => 25,
            ],
        ] as $attributes) {
            Product::updateOrCreate(
                ['name' => $attributes['name']],
                [
                    'seller_id' => $users[$attributes['seller']]->id,
                    'category_id' => $categories[$attributes['category']],
                    'description' => $attributes['description'],
                    'price' => $attributes['price'],
                    'stock_quantity' => $attributes['stock_quantity'],
                    'image_path' => $attributes['image_path'],
                    'status' => 'active',
                ],
            );
        }
    }
}
