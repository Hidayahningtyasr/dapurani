<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Hapus order items terlebih dahulu
        DB::table('order_items')->delete();
        
        // Hapus produk lama
        DB::table('products')->delete();

        // Get category IDs
        $paketSeafoodId = DB::table('categories')->where('slug', 'paket-seafood')->value('id');
        $menuSatuanId = DB::table('categories')->where('slug', 'menu-satuan')->value('id');
        $menuSpecialId = DB::table('categories')->where('slug', 'menu-special')->value('id');
        $sideDishesId = DB::table('categories')->where('slug', 'side-dishes')->value('id');

        // Tambah produk seafood dan gambarnya
        $products = [
            [
                'name' => 'Paket Seafood Party',
                'description' => 'Paket seafood lengkap untuk 10 orang termasuk kepiting, udang, kerang, dan ikan bakar',
                'price' => 1500000,
                'stock' => 999,
                'category_id' => $paketSeafoodId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Paket Seafood Family',
                'description' => 'Paket seafood untuk 5 orang dengan pilihan seafood premium',
                'price' => 850000,
                'stock' => 999,
                'category_id' => $paketSeafoodId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Kepiting Saus Padang',
                'description' => 'Kepiting segar dimasak dengan saus padang special',
                'price' => 250000,
                'stock' => 50,
                'category_id' => $menuSatuanId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Udang Bakar Madu',
                'description' => 'Udang bakar dengan olesan madu special',
                'price' => 150000,
                'stock' => 100,
                'category_id' => $menuSatuanId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Gurame Bakar Special',
                'description' => 'Gurame segar dibakar dengan bumbu rahasia chef',
                'price' => 180000,
                'stock' => 30,
                'category_id' => $menuSpecialId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Lobster Thermidor',
                'description' => 'Lobster premium dimasak dengan saus thermidor',
                'price' => 450000,
                'stock' => 20,
                'category_id' => $menuSpecialId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cumi Sambal Matah',
                'description' => 'Cumi segar dengan sambal matah khas Bali',
                'price' => 120000,
                'stock' => 80,
                'category_id' => $menuSatuanId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Nasi Putih',
                'description' => 'Nasi putih pulen (1 porsi)',
                'price' => 15000,
                'stock' => 999,
                'category_id' => $sideDishesId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Plecing Kangkung',
                'description' => 'Sayur kangkung dengan bumbu plecing khas',
                'price' => 25000,
                'stock' => 100,
                'category_id' => $sideDishesId,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Sambal Matah',
                'description' => 'Sambal matah khas Bali',
                'price' => 15000,
                'stock' => 200,
                'category_id' => $sideDishesId,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($products as $product) {
            // Insert product
            DB::table('products')->insert($product);
            $productId = DB::getPdo()->lastInsertId();

            // Get product name without special characters for image filename
            $imageName = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $product['name']));

            // Insert product image
            DB::table('product_images')->insert([
                'product_id' => $productId,
                'image' => 'assets/produk/' . $imageName . '.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    public function down()
    {
        DB::table('products')->truncate();
    }
};
