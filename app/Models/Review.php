<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'product_id',
        'user_id',
        'name',
        'rating',
        'comment',
        'review_images',
        'seller_response'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'review_images' => 'array',
    ];

    /**
     * রিঅ্যাকশন রিলেশনশিপ
     * রিলেশনটি সঠিকভাবে কাজ করার জন্য ReviewReaction মডেলের সাথে কানেক্ট করা হয়েছে।
     */
    public function reactions()
    {
        return $this->hasMany(ReviewReaction::class, 'review_id');
    }

    /**
     * Get the user that wrote the review.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that the review belongs to.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}