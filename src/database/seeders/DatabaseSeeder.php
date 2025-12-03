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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('products')->truncate();
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $now = Carbon::now();

        $admin = DB::table('users')->insertGetId([
            'name' => 'Ghifari Hamdanigiar',
            'email' => 'aghifari1206@gmail.com',
            'password' => '$2y$12$Z02qWHJuNe68bmGXT9TmWumtfSH7OTrMXlKxAPtxEw62UJQeM7IDW',
            'created_at' => $now, 'updated_at' => $now
        ]);

        // --- 1. INSERT KATEGORI ---
        // Kita simpan ID kategori ke variabel agar mudah dipanggil di produk
        $catMainCourse = DB::table('categories')->insertGetId([
            'name' => 'Main Course',
            'slug' => 'main-course',
            'image' => 'https://placehold.co/400x300/orange/white?text=Main+Course', // Placeholder
            'is_active' => true,
            'created_at' => $now, 'updated_at' => $now
        ]);

        $catMinuman = DB::table('categories')->insertGetId([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'image' => 'https://placehold.co/400x300/blue/white?text=Minuman',
            'is_active' => true,
            'created_at' => $now, 'updated_at' => $now
        ]);

        $catDessert = DB::table('categories')->insertGetId([
            'name' => 'Dessert', // Saya perbaiki ejaannya dari 'desert'
            'slug' => 'dessert',
            'image' => 'https://placehold.co/400x300/pink/white?text=Dessert',
            'is_active' => true,
            'created_at' => $now, 'updated_at' => $now
        ]);

        $catCamilan = DB::table('categories')->insertGetId([
            'name' => 'Camilan',
            'slug' => 'camilan',
            'image' => 'https://placehold.co/400x300/yellow/white?text=Camilan',
            'is_active' => true,
            'created_at' => $now, 'updated_at' => $now
        ]);

        // --- 2. DATA PRODUK ---
        $products = [
            // MAIN COURSE
            [
                'category_id' => $catMainCourse,
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'price' => 10000,
                'description' => 'Nasi yang digoreng dengan bumbu rempah spesial, sayuran, dan irisan bakso/sosis. Pilihan klasik yang selalu menggugah selera.',
            ],
            [
                'category_id' => $catMainCourse,
                'name' => 'Ayam Bakar',
                'slug' => 'ayam-bakar',
                'price' => 15000,
                'description' => 'Potongan ayam yang dibakar dengan bumbu kecap manis pedas khas. Disajikan dengan sambal dan lalapan segar.',
            ],
            [
                'category_id' => $catMainCourse,
                'name' => 'Ayam Goreng Madu',
                'slug' => 'ayam-goreng-madu',
                'price' => 17000,
                'description' => 'Ayam yang digoreng hingga renyah, kemudian dilumuri dengan saus madu manis gurih yang unik.',
            ],
            [
                'category_id' => $catMainCourse,
                'name' => 'Nasi Putih',
                'slug' => 'nasi-putih',
                'price' => 5000,
                'description' => 'Seporsi nasi putih hangat sebagai pendamping ideal untuk lauk pauk pilihan Anda.',
            ],
            [
                'category_id' => $catMainCourse,
                'name' => 'Sate Ayam',
                'slug' => 'sate-ayam',
                'price' => 18000,
                'description' => 'Tusukan daging ayam yang dipanggang sempurna dan disiram dengan bumbu kacang yang kaya rasa.',
            ],

            // MINUMAN
            [
                'category_id' => $catMinuman,
                'name' => 'Es Kopi Latte',
                'slug' => 'es-kopi-latte',
                'price' => 25000,
                'description' => 'Kombinasi espresso, susu segar, dan sedikit pemanis yang disajikan dingin. Rasa kopi yang lembut dan creamy.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Es Americano',
                'slug' => 'es-americano',
                'price' => 10000,
                'description' => 'Espresso murni yang diencerkan dengan air dan disajikan dengan es. Rasa kopi yang kuat dan menyegarkan.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Es Kopi Gula Aren',
                'slug' => 'es-kopi-gula-aren',
                'price' => 28000,
                'description' => 'Perpaduan unik antara espresso, susu, dan sirup gula aren asli. Manis, gurih, dan kekinian.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Es Susu',
                'slug' => 'es-susu',
                'price' => 22000,
                'description' => 'Susu segar dingin yang manis dan menyegarkan. Pilihan tepat untuk penyuka minuman non-kopi.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Es Teh Manis',
                'slug' => 'es-teh-manis',
                'price' => 17000,
                'description' => 'Teh yang diseduh hangat dan disajikan dingin dengan takaran gula pas.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Es Teh Tawar',
                'slug' => 'es-teh-tawar',
                'price' => 15000, // Saya asumsikan harga beda sedikit atau sama (di list 17k digabung, disini dipisah agar jelas)
                'description' => 'Teh yang diseduh hangat dan disajikan dingin tanpa pemanis tambahan.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Matcha',
                'slug' => 'matcha',
                'price' => 25000,
                'description' => 'Minuman teh hijau Jepang (matcha) yang lembut dan sedikit pahit, disajikan dengan susu dan es.',
            ],
            [
                'category_id' => $catMinuman,
                'name' => 'Creamy Cocolatte',
                'slug' => 'creamy-cocolatte',
                'price' => 25000,
                'description' => 'Minuman cokelat dingin yang kaya rasa, creamy, dan memanjakan lidah.',
            ],

            // DESSERT
            [
                'category_id' => $catDessert,
                'name' => 'Waffle Ice Cream',
                'slug' => 'waffle-ice-cream',
                'price' => 20000,
                'description' => 'Waffle hangat yang renyah di luar, lembut di dalam, disajikan dengan satu scoop es krim pilihan.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Donut Chocolatte',
                'slug' => 'donut-chocolatte',
                'price' => 17000,
                'description' => 'Donat empuk yang dilapisi glasur cokelat manis yang lezat.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Donut Vanilla',
                'slug' => 'donut-vanilla',
                'price' => 17000,
                'description' => 'Donat empuk dengan glasur vanila klasik yang manis dan lembut.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Chocolate Cake',
                'slug' => 'chocolate-cake',
                'price' => 20000,
                'description' => 'Potongan kue cokelat yang moist dan padat, dengan lapisan cokelat lezat di atasnya.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Cheesecake',
                'slug' => 'cheesecake',
                'price' => 20000,
                'description' => 'Kue keju yang lembut dan creamy di atas alas remah biskuit.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Ice Cream Matcha',
                'slug' => 'ice-cream-matcha',
                'price' => 15000,
                'description' => 'Satu scoop es krim rasa teh hijau yang unik dan menyegarkan.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Ice Cream Vanilla',
                'slug' => 'ice-cream-vanilla',
                'price' => 15000,
                'description' => 'Satu scoop es krim rasa vanila klasik yang manis dan disukai semua kalangan.',
            ],
            [
                'category_id' => $catDessert,
                'name' => 'Ice Cream Strawberry',
                'slug' => 'ice-cream-strawberry',
                'price' => 15000,
                'description' => 'Satu scoop es krim rasa stroberi yang asam manis segar.',
            ],

            // CAMILAN
            [
                'category_id' => $catCamilan,
                'name' => 'Kentang Goreng',
                'slug' => 'kentang-goreng',
                'price' => 20000,
                'description' => 'Potongan kentang yang digoreng hingga keemasan dan renyah. Disajikan dengan saus pilihan.',
            ],
            [
                'category_id' => $catCamilan,
                'name' => 'Dimsum',
                'slug' => 'dimsum',
                'price' => 25000,
                'description' => 'Pilihan aneka dimsum yang dikukus hangat, disajikan dengan saus cocol pedas gurih.',
            ],
            [
                'category_id' => $catCamilan,
                'name' => 'Sushi Roll',
                'slug' => 'sushi-roll',
                'price' => 32000,
                'description' => 'Gulungan nasi khas Jepang dengan isian sayuran, seafood, atau daging. Pilihan sushi yang praktis dan lezat.',
            ],
            [
                'category_id' => $catCamilan,
                'name' => 'Rujak Cireng',
                'slug' => 'rujak-cireng',
                'price' => 28000,
                'description' => 'Cireng (olahan aci) yang digoreng hingga garing di luar dan kenyal di dalam, disajikan dengan bumbu rujak pedas manis.',
            ],
            [
                'category_id' => $catCamilan,
                'name' => 'Tahu Cabe Garam',
                'slug' => 'tahu-cabe-garam',
                'price' => 29000,
                'description' => 'Potongan tahu yang digoreng garing, ditumis bersama irisan cabai, bawang putih, dan bumbu garam yang gurih pedas.',
            ],
            [
                'category_id' => $catCamilan,
                'name' => 'Mix Platter',
                'slug' => 'mix-platter',
                'price' => 47000,
                'description' => 'Sajian lengkap berbagai camilan dalam satu piring: sosis, nugget, dan kentang goreng. Cocok untuk berbagi.',
            ],
        ];

        // --- 3. INSERT BATCH PRODUK ---
        foreach ($products as $prod) {
            DB::table('products')->insert([
                'category_id' => $prod['category_id'],
                'name' => $prod['name'],
                'slug' => $prod['slug'],
                'description' => $prod['description'],
                'price' => $prod['price'],
                'image' => 'https://placehold.co/600x400/e2e8f0/475569?text=' . str_replace(' ', '+', $prod['name']), // Placeholder Image otomatis ada namanya
                'is_available' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}