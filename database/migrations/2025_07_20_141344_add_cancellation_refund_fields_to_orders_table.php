<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cancellation fields
            $table->timestamp('cancelled_at')->nullable()->after('confirmation_notes');
            $table->string('cancellation_reason', 255)->nullable()->after('cancelled_at');
            $table->text('cancellation_notes')->nullable()->after('cancellation_reason');
            $table->enum('cancelled_by', ['customer', 'admin', 'system'])->nullable()->after('cancellation_notes');
            
            // Refund fields
            $table->enum('refund_status', ['pending', 'processing', 'approved', 'rejected', 'completed'])->nullable()->after('cancelled_by');
            $table->timestamp('refund_requested_at')->nullable()->after('refund_status');
            $table->timestamp('refund_processed_at')->nullable()->after('refund_requested_at');
            $table->string('refund_method', 50)->nullable()->after('refund_processed_at');
            $table->string('refund_reference', 100)->nullable()->after('refund_method');
            $table->text('refund_notes')->nullable()->after('refund_reference');
            $table->decimal('refund_amount', 15, 2)->nullable()->after('refund_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop cancellation fields
            $table->dropColumn([
                'cancelled_at',
                'cancellation_reason',
                'cancellation_notes',
                'cancelled_by',
                // Drop refund fields
                'refund_status',
                'refund_requested_at',
                'refund_processed_at',
                'refund_method',
                'refund_reference',
                'refund_notes',
                'refund_amount'
            ]);
        });
    }
};
