<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * (Explicit করে দিচ্ছি, confusion এড়াতে)
     */
    protected $table = 'offers';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'title',
        'image',
        'price',
        'discount',
        'description',
        'status'
    ];

    /**
     * Casts
     */
    protected $casts = [
        'price'    => 'float',
        'discount' => 'integer',
        'status'   => 'boolean',
    ];
}