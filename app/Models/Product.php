<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'sale_price',
        'stock',
        'is_active',
        'category_id'
    ];

    protected $casts = [
        'price' => 'integer',
        'sale_price' => 'integer',
        'is_active' => 'boolean'
    ];

    protected $attributes = [
        'price' => 0,
        'sale_price' => null
    ];

    public function setPriceAttribute($value)
    {
        if (is_string($value)) {
            $value = preg_replace('/[^0-9]/', '', $value);
        }
        $this->attributes['price'] = (int) $value;
    }

    public function setSalePriceAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['sale_price'] = null;
            return;
        }
        if (is_string($value)) {
            $value = preg_replace('/[^0-9]/', '', $value);
        }
        $this->attributes['sale_price'] = (int) $value;
    }

    /**
     * Get the category that owns the product
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the product's images
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get the order items for the product
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the product's primary image
     */
    public function getPrimaryImageAttribute()
    {
        $primaryImage = $this->images()->where('is_primary', true)->first();
        if ($primaryImage) {
            return $primaryImage->image_url;
        }
        return asset('images/no-image.png');
    }

    /**
     * Get the current price (sale price if available, otherwise regular price)
     */
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    /**
     * Check if product is on sale
     */
    public function getIsOnSaleAttribute()
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->is_on_sale) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }
        return 0;
    }



    /**
     * Get the product's image URL
     */
    public function getImageUrlAttribute()
    {
        return $this->primary_image;
    }

    /**
     * Get the attributes for the product
     */
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    /**
     * Get the reviews for the product through orders
     */
    public function reviews()
    {
        return $this->hasManyThrough(
            Review::class,
            OrderItem::class,
            'product_id',  // Foreign key on order_items table
            'order_id',    // Foreign key on reviews table
            'id',          // Local key on products table
            'order_id'     // Local key on order_items table
        );
    }

    /**
     * Get the average rating for the product
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get the total number of reviews
     */
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }
}
