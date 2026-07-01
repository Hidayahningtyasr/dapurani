<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Get product IDs
        $paketPartyId = DB::table('products')->where('name', 'Paket Seafood Party')->value('id');
        $paketFamilyId = DB::table('products')->where('name', 'Paket Seafood Family')->value('id');
        $kepitingId = DB::table('products')->where('name', 'Kepiting Saus Padang')->value('id');
        $udangId = DB::table('products')->where('name', 'Udang Bakar Madu')->value('id');
        $gurameId = DB::table('products')->where('name', 'Gurame Bakar Special')->value('id');
        $lobsterId = DB::table('products')->where('name', 'Lobster Thermidor')->value('id');
        $cumiId = DB::table('products')->where('name', 'Cumi Sambal Matah')->value('id');
        $nasiId = DB::table('products')->where('name', 'Nasi Putih')->value('id');
        $kangkungId = DB::table('products')->where('name', 'Plecing Kangkung')->value('id');
        $sambalId = DB::table('products')->where('name', 'Sambal Matah')->value('id');

        // Add product images
        DB::table('product_images')->insert([
            [
                'product_id' => $paketPartyId,
                'image' => 'assets/produk/paket-party.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $paketFamilyId,
                'image' => 'assets/produk/paket-family.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $kepitingId,
                'image' => 'assets/produk/kepiting-saus-padang.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $udangId,
                'image' => 'assets/produk/udang-bakar.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $gurameId,
                'image' => 'assets/produk/gurame-bakar.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $lobsterId,
                'image' => 'assets/produk/lobster-thermidor.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $cumiId,
                'image' => 'assets/produk/cumi-sambal-matah.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $nasiId,
                'image' => 'assets/produk/nasi-putih.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $kangkungId,
                'image' => 'assets/produk/plecing-kangkung.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_id' => $sambalId,
                'image' => 'assets/produk/sambal-matah.jpg',
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down()
    {
        DB::table('product_images')->truncate();
    }
};
