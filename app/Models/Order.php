<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\User;

class Order extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = ['user_id', 'total', 'status'];

    /**
     * Relationship: Order has many items
     * আপনার কন্ট্রোলারে orderItems() কল করা হয়েছে, তাই এখানে এই নামটিই রাখুন
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // আগের items() মেথডটি রাখতে চাইলে রাখতে পারেন, সমস্যা নেই
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship: Order belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}