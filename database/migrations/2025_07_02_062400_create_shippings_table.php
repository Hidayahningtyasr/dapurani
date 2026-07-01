<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('shipping_method_id')->constrained('shipping_methods')->onDelete('restrict');
            $table->enum('status', ['menunggu_diambil', 'sudah_dikirim', 'sudah_diterima'])->default('menunggu_diambil');
            $table->boolean('notify_customer')->default(true);
            $table->boolean('notify_admin')->default(false);
            $table->boolean('auto_update')->default(false);
            $table->string('notes', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};
