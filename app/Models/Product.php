<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\Category;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * @var array
     */
    protected $fillable = [
        'category_id',
        'name',
        'price',
        'old_price',
        'discount',
        'stock',
        'sku',
        'rating',
        'image',
        'is_trending',
        'colour',
        'fabric',
        'value_addition',
        'cut_fit',
        'care',
        'description',
        'ingredients',
        'usage',
        'net_weight',
    ];

    /**
     * Product Reviews Relationship
     * প্রতিটি প্রোডাক্টের অনেকগুলো রিভিউ থাকতে পারে
     */
    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    /**
     * Category Relationship
     * প্রোডাক্টটি কোন ক্যাটাগরির অন্তর্ভুক্ত
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Average Rating Accessor
     * অটোমেটিক গড় রেটিং হিসাব করার জন্য
     */
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating'), 1) ?: 0;
    }
}