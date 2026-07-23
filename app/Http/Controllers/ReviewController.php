<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use App\Models\ReviewReaction; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * রিভিউ সাবমিট করার মেথড
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name'       => 'required|string|max:255',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string',
        ]);

        // কেনার শর্ত যাচাই
        if (Auth::check()) {
            $hasPurchased = Order::where('user_id', Auth::id())
                ->where('status', 'delivered')
                ->whereHas('orderItems', function($query) use ($request) {
                    $query->where('product_id', $request->product_id);
                })
                ->exists();

            if (!$hasPurchased) {
                return back()->with('error', 'আপনি এই পণ্যটি কেনেননি অথবা এখনো ডেলিভারি পাননি!');
            }
        }

        Review::create([
            'product_id'      => $request->product_id,
            'user_id'         => Auth::id() ?? null,
            'name'            => $request->name,
            'rating'          => $request->rating,
            'comment'         => $request->comment,
        ]);

        return back()->with('success', 'আপনার মূল্যবান রিভিউটির জন্য ধন্যবাদ!');
    }

    /**
     * সেলার কর্তৃক রিপ্লাই দেওয়ার মেথড
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'seller_response' => 'required|string|max:1000',
        ]);

        $review = Review::findOrFail($id);
        $review->update([
            'seller_response' => $request->seller_response
        ]);

        return back()->with('success', 'রিপ্লাই যোগ করা হয়েছে!');
    }

    /**
     * রিঅ্যাকশন হ্যান্ডেল করার মেথড
     */
    public function react(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:like,love,sad,angry',
        ]);

        if (!Auth::check()) {
            return back()->with('error', 'রিঅ্যাকশন দিতে লগইন করুন!');
        }

        $reaction = ReviewReaction::where('review_id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($reaction) {
            if ($reaction->type === $request->type) {
                $reaction->delete();
            } else {
                $reaction->update(['type' => $request->type]);
            }
        } else {
            ReviewReaction::create([
                'review_id' => $id,
                'user_id'   => Auth::id(),
                'type'      => $request->type,
            ]);
        }

        return back();
    }

    /**
     * রিভিউ ডিলিট করার মেথড
     */
    public function destroy($id) 
    {
        $review = Review::findOrFail($id);
        $review->delete();
        
        return back()->with('success', 'রিভিউটি ডিলিট করা হয়েছে!');
    }
}