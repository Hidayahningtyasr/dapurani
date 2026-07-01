<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_number',
        'supplier_id',
        'date',
        'total_amount',
        'status',
        'notes'
    ];

    protected $dates = [
        'date',
        'created_at',
        'updated_at'
    ];

    protected $dateFormat = 'Y-m-d';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'total_amount' => 'decimal:2',
    ];
    
    /**
     * Get the formatted date attribute
     *
     * @return string
     */
    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('d F Y') : null;
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
