<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed default cashier user with ID 1
        User::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Kasir Utama',
                'email' => 'kasir@coffeeshop.com',
                'password' => bcrypt('password123'),
            ]
        );

        // 2. Seed coffee shop products
        $products = [
            // Kategori: Kopi
            [
                'name' => 'Espresso Single',
                'price' => 18000,
                'stock' => 50,
                'category' => 'Coffee',
                'image' => null,
            ],
            [
                'name' => 'Americano',
                'price' => 22000,
                'stock' => 45,
                'category' => 'Coffee',
                'image' => null,
            ],
            [
                'name' => 'Cafe Latte',
                'price' => 28000,
                'stock' => 35,
                'category' => 'Coffee',
                'image' => null,
            ],
            [
                'name' => 'Cappuccino',
                'price' => 28000,
                'stock' => 30,
                'category' => 'Coffee',
                'image' => null,
            ],
            [
                'name' => 'Caramel Macchiato',
                'price' => 35000,
                'stock' => 25,
                'category' => 'Coffee',
                'image' => null,
            ],
            [
                'name' => 'Kopi Gula Aren Senja',
                'price' => 24000,
                'stock' => 60,
                'category' => 'Coffee',
                'image' => null,
            ],
            
            // Kategori: Non-Kopi
            [
                'name' => 'Matcha Latte Premium',
                'price' => 32000,
                'stock' => 25,
                'category' => 'Non-Coffee',
                'image' => null,
            ],
            [
                'name' => 'Red Velvet Special',
                'price' => 30000,
                'stock' => 20,
                'category' => 'Non-Coffee',
                'image' => null,
            ],
            [
                'name' => 'Taro Classic Latte',
                'price' => 28000,
                'stock' => 25,
                'category' => 'Non-Coffee',
                'image' => null,
            ],
            [
                'name' => 'Signature Dark Chocolate',
                'price' => 29000,
                'stock' => 30,
                'category' => 'Non-Coffee',
                'image' => null,
            ],
            [
                'name' => 'Ice Peach Tea',
                'price' => 22000,
                'stock' => 40,
                'category' => 'Non-Coffee',
                'image' => null,
            ],
            
            // Kategori: Makanan/Cemilan
            [
                'name' => 'Butter Croissant',
                'price' => 26000,
                'stock' => 15,
                'category' => 'Food',
                'image' => null,
            ],
            [
                'name' => 'Chocolate Muffin Fudge',
                'price' => 28000,
                'stock' => 12,
                'category' => 'Food',
                'image' => null,
            ],
            [
                'name' => 'Cinnamon Sweet Roll',
                'price' => 27000,
                'stock' => 15,
                'category' => 'Food',
                'image' => null,
            ],
            [
                'name' => 'Truffle French Fries',
                'price' => 24000,
                'stock' => 20,
                'category' => 'Food',
                'image' => null,
            ],
            [
                'name' => 'Smoked Beef Sandwich',
                'price' => 34000,
                'stock' => 10,
                'category' => 'Food',
                'image' => null,
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['name' => $p['name']], $p);
        }
    }
}
