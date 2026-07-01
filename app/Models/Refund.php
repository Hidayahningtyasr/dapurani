<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'order_id',
        'reason',
        'status', // pending, approved, rejected
        'admin_notes',
        'bank_name',
        'account_name',
        'account_number',
        'refund_amount',
        'proof_images'
    ];

    protected $casts = [
        'proof_images' => 'array',
        'refund_amount' => 'decimal:2'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
