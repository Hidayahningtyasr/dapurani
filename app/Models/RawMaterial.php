<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $fillable = [
        'name',
        'code',
        'description',
        'unit',
        'minimum_stock',
        'current_stock',
        'category',
        'status'
    ];

    /**
     * Get all purchase items for this raw material
     */
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * Get all purchases that include this raw material
     */
    public function purchases()
    {
        return $this->belongsToMany(Purchase::class, 'purchase_items')
            ->using(PurchaseItem::class)
            ->withPivot(['quantity', 'unit_price', 'total_price'])
            ->withTimestamps();
    }
}
