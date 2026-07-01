<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Hapus data produk terlebih dahulu
        DB::table('products')->delete();
        
        // Hapus kategori lama
        DB::table('categories')->delete();

        // Helper function untuk membuat slug
        function makeSlug($text) {
            return strtolower(str_replace(' ', '-', $text));
        }

        // Tambah kategori baru untuk seafood
        DB::table('categories')->insert([
            [
                'name' => 'Paket Seafood',
                'description' => 'Paket lengkap seafood untuk berbagai acara',
                'slug' => 'paket-seafood',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Menu Satuan',
                'description' => 'Pilihan menu seafood satuan',
                'slug' => 'menu-satuan',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Menu Special',
                'description' => 'Menu special dan signature dishes',
                'slug' => 'menu-special',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Side Dishes',
                'description' => 'Pelengkap hidangan seafood',
                'slug' => 'side-dishes',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down()
    {
        DB::table('categories')->truncate();
    }
};
