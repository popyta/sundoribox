<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ এটা দরকার
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory; // ✅ এটা ঠিক আছে

    // Table name (optional, Laravel default: banners)
    protected $table = 'banners';

    // Mass assignable fields
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'link',
    ];

    // Optionally, you can disable timestamps if not needed
    // public $timestamps = false;
}