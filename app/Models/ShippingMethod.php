<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'cost',
        'description',
        'is_active'
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Get formatted cost
     */
    public function getFormattedCostAttribute()
    {
        return 'Rp ' . number_format($this->cost, 2, ',', '.');
    }
}
