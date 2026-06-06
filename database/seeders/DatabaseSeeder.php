<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN USER ──────────────────────────
        User::create([
            'name' => 'Admin MOKU',
            'email' => 'admin@moku.id',
            'password' => Hash::make('Admin@12345'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // ── CATEGORIES ──────────────────────────
        $signature = Category::create(['name' => 'Signature', 'slug' => 'signature', 'description' => 'Menu andalan MOKU']);
        $variation = Category::create(['name' => 'Matcha Variation', 'slug' => 'matcha-variation', 'description' => 'Variasi matcha unik']);
        $refresher = Category::create(['name' => 'Refreshers', 'slug' => 'refreshers', 'description' => 'Minuman segar']);
        $dessert = Category::create(['name' => 'Dessert', 'slug' => 'dessert', 'description' => 'Makanan penutup']);
        $addon = Category::create(['name' => 'Add-Ons', 'slug' => 'add-ons', 'description' => 'Tambahan pilihan']);

        // ── PRODUCTS ────────────────────────────
        $products = [
            // Signature
            ['name' => 'MOKU Signature', 'category_id' => $signature->id, 'price' => 45000, 'description' => 'Cold whisked ceremonial grade matcha dengan house blend milk pilihan.', 'is_featured' => true],
            ['name' => 'MOKU Oat', 'category_id' => $signature->id, 'price' => 45000, 'description' => 'Cold whisked ceremonial grade matcha dengan oat milk creamy.', 'is_featured' => true],
            ['name' => 'MOKU Hojicha', 'category_id' => $signature->id, 'price' => 45000, 'description' => 'Cold whisked hojicha premium dengan house blend milk.', 'is_featured' => true],

            // Matcha Variation
            ['name' => 'Matcha Corn Milk', 'category_id' => $variation->id, 'price' => 52000, 'description' => 'Cold whisked ceremonial grade matcha dengan homemade corn milk.', 'is_featured' => true],
            ['name' => 'Matcha Red Bean', 'category_id' => $variation->id, 'price' => 52000, 'description' => 'Cold whisked ceremonial grade matcha, house blend milk, azuki.', 'is_featured' => true],
            ['name' => 'Matcha Gokago', 'category_id' => $variation->id, 'price' => 65000, 'description' => 'Cold whisked ceremonial grade matcha, house blend milk, matcha gelato.', 'is_featured' => true],
            ['name' => 'Matcha Strawberry', 'category_id' => $variation->id, 'price' => 52000, 'description' => 'Ceremonial grade matcha, house blend milk, fresh strawberry puree.'],
            ['name' => 'Hojicha Strawberry', 'category_id' => $variation->id, 'price' => 52000, 'description' => 'Cold whisked hojicha, house blend milk, fresh strawberry puree.'],

            // Refreshers
            ['name' => 'MOKU Coconut', 'category_id' => $refresher->id, 'price' => 52000, 'description' => 'Matcha cream, coconut water, coconut gel segar.'],
            ['name' => 'Lemonade Usucha', 'category_id' => $refresher->id, 'price' => 42000, 'description' => 'Matcha usucha segar dengan fresh lemon water.'],

            // Dessert
            ['name' => 'Matcha Burnt Cheesecake', 'category_id' => $dessert->id, 'price' => 40000, 'description' => 'Ceremonial matcha burnt cheesecake dengan crumble topping.'],
            ['name' => 'Cream Cheese Sourdough', 'category_id' => $dessert->id, 'price' => 25000, 'description' => 'Ceremonial matcha soft sour dough dengan cream cheese.'],
            ['name' => 'Red Bean Sourdough', 'category_id' => $dessert->id, 'price' => 25000, 'description' => 'Ceremonial matcha soft sour dough, kinako flour, azuki paste.'],

            // Add-Ons
            ['name' => 'Gelato Matcha', 'category_id' => $addon->id, 'price' => 25000, 'description' => 'Tambahan gelato matcha premium.'],
            ['name' => 'Gelato Strawberry', 'category_id' => $addon->id, 'price' => 25000, 'description' => 'Tambahan gelato strawberry segar.'],
            ['name' => 'Mineral Water', 'category_id' => $addon->id, 'price' => 5000, 'description' => 'Air mineral pilihan.'],
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $product['category_id'],
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => 100,
                'is_featured' => $product['is_featured'] ?? false,
            ]);
        }
    }
}