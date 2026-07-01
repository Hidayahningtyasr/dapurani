<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First convert existing prices to integers
        $products = DB::table('products')->get();
        foreach ($products as $product) {
            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'price' => (int) $product->price,
                    'sale_price' => $product->sale_price ? (int) $product->sale_price : null
                ]);
        }

        // Then modify columns
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price', 'sale_price']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('price')->after('description');
            $table->unsignedBigInteger('sale_price')->nullable()->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price', 'sale_price']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->after('description');
            $table->decimal('sale_price', 10, 2)->nullable()->after('price');
        });
    }
};
