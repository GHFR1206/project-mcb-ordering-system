<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Matikan pengecekan foreign key agar bisa truncate (bersihkan) tabel tanpa error
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('products')->truncate();
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        // --- 1. INSERT KATEGORI ---
        $categories = [
            ['name' => 'Burger & Wraps', 'slug' => 'burger', 'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Double-Big-Mac-1:product-header-desktop?wid=830&hei=458&dpr=off'],
            ['name' => 'Ayam & Nasi', 'slug' => 'chicken', 'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Chicken-McNuggets-10pc:product-header-desktop?wid=830&hei=458&dpr=off'],
            ['name' => 'Minuman', 'slug' => 'drink', 'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Coca-Cola-Classic-Small:product-header-desktop?wid=830&hei=458&dpr=off'],
            ['name' => 'Dessert', 'slug' => 'dessert', 'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-McFlurry-with-OREO-Cookies:product-header-desktop?wid=830&hei=458&dpr=off'],
            ['name' => 'Camilan', 'slug' => 'snack', 'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Fries-Small:product-header-desktop?wid=830&hei=458&dpr=off'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'image' => $cat['image'], // Pastikan kolom image ada di tabel categories, atau hapus baris ini
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Ambil ID Kategori untuk Foreign Key
        $catBurger = DB::table('categories')->where('slug', 'burger')->value('id');
        $catChicken = DB::table('categories')->where('slug', 'chicken')->value('id');
        $catDrink = DB::table('categories')->where('slug', 'drink')->value('id');
        $catDessert = DB::table('categories')->where('slug', 'dessert')->value('id');
        $catSnack = DB::table('categories')->where('slug', 'snack')->value('id');

        // --- 2. INSERT PRODUK ---
        $products = [
            // BURGER
            [
                'category_id' => $catBurger,
                'name' => 'Big Mac',
                'slug' => 'big-mac',
                'description' => 'Burger ikonik dengan dua lapis daging sapi, saus spesial, selada, keju, acar, dan bawang di roti wijen.',
                'price' => 41000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Big-Mac-1:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catBurger,
                'name' => 'Double Cheeseburger',
                'slug' => 'double-cheeseburger',
                'description' => 'Dua lapis daging sapi dengan dua lembar keju leleh, acar, saus tomat dan mustard.',
                'price' => 36000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Double-Cheeseburger:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catBurger,
                'name' => 'McChicken',
                'slug' => 'mcchicken',
                'description' => 'Daging ayam olahan renyah dengan selada segar dan saus mayones istimewa.',
                'price' => 28000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-McChicken-1:product-header-desktop?wid=830&hei=458&dpr=off',
            ],

            // AYAM
            [
                'category_id' => $catChicken,
                'name' => 'PaNas 1 (Ayam Krispy)',
                'slug' => 'panas-1-krispy',
                'description' => 'Paket Nasi dengan 1 potong Ayam Krispy, Nasi hangat, dan Fruit Tea.',
                'price' => 34500,
                'image' => 'https://www.mcdonalds.co.id/uploads/menu/paket-panas-special.png',
            ],
            [
                'category_id' => $catChicken,
                'name' => 'PaNas 2 (Ayam Spicy)',
                'slug' => 'panas-2-spicy',
                'description' => 'Paket puas dengan 2 potong Ayam Spicy, Nasi hangat, dan Fruit Tea.',
                'price' => 52000,
                'image' => 'https://www.mcdonalds.co.id/uploads/menu/paket-panas-2.png',
            ],
            [
                'category_id' => $catChicken,
                'name' => 'McNuggets (6 pcs)',
                'slug' => 'mcnuggets-6',
                'description' => '6 potong ayam olahan yang digoreng kecoklatan renyah.',
                'price' => 26000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Chicken-McNuggets-6pc:product-header-desktop?wid=830&hei=458&dpr=off',
            ],

            // MINUMAN
            [
                'category_id' => $catDrink,
                'name' => 'Coca Cola',
                'slug' => 'coca-cola',
                'description' => 'Minuman bersoda rasa cola yang menyegarkan.',
                'price' => 11000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Coca-Cola-Classic-Small:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catDrink,
                'name' => 'Iced Coffee',
                'slug' => 'iced-coffee',
                'description' => 'Kopi susu dingin dari 100% biji kopi Arabika.',
                'price' => 19000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Iced-Coffee-Medium:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catDrink,
                'name' => 'Fanta Strawberry',
                'slug' => 'fanta',
                'description' => 'Minuman bersoda rasa stroberi.',
                'price' => 11000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-fanta-orange-1:product-header-desktop?wid=830&hei=458&dpr=off', // Placeholder Fanta
            ],

            // DESSERT
            [
                'category_id' => $catDessert,
                'name' => 'McFlurry Oreo',
                'slug' => 'mcflurry-oreo',
                'description' => 'Soft ice cream vanilla dengan remahan biskuit Oreo.',
                'price' => 14500,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-McFlurry-with-OREO-Cookies:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Apple Pie',
                'slug' => 'apple-pie',
                'description' => 'Pie renyah berisi potongan buah apel dan kayu manis.',
                'price' => 12500,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Baked-Hot-Apple-Pie:product-header-desktop?wid=830&hei=458&dpr=off',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Chocolate Sundae',
                'slug' => 'choco-sundae',
                'description' => 'Es krim vanilla lembut dengan saus cokelat hangat.',
                'price' => 12000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Hot-Fudge-Sundae:product-header-desktop?wid=830&hei=458&dpr=off',
            ],

            // CAMILAN
            [
                'category_id' => $catSnack,
                'name' => 'French Fries (Medium)',
                'slug' => 'fries-medium',
                'description' => 'Kentang goreng legendaris McDonald\'s, renyah di luar lembut di dalam.',
                'price' => 21000,
                'image' => 'https://s7d1.scene7.com/is/image/mcdonalds/t-mcdonalds-Fries-Medium:product-header-desktop?wid=830&hei=458&dpr=off',
            ]
        ];

        // Insert Batch Produk
        foreach ($products as $prod) {
            DB::table('products')->insert([
                'category_id' => $prod['category_id'],
                'name' => $prod['name'],
                'slug' => $prod['slug'],
                'description' => $prod['description'],
                'price' => $prod['price'],
                'image' => $prod['image'],
                'is_available' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}