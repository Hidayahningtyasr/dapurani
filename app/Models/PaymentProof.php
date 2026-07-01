<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Order;

class PaymentProof extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'file_path',
        'bank_name',
        'account_name',
        'account_number',
        'amount',
        'notes'
    ];

    /**
     * Get the order that owns the payment proof
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
