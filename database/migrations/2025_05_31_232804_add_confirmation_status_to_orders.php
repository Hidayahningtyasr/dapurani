<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('confirmation_status')->nullable()->after('customer_verified_at');
            $table->text('confirmation_notes')->nullable()->after('confirmation_status');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['confirmation_status', 'confirmation_notes']);
        });
    }
};
