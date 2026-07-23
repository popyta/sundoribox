<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function show($slug)
    {
        // ১. স্ল্যাগ অনুযায়ী ক্যাটাগরি খুঁজে বের করা (সাথে চাইল্ড ক্যাটাগরিগুলোসহ)
        $category = Category::where('slug', $slug)->with('children')->firstOrFail();

        // ২. মেইন ক্যাটাগরি এবং তার সাব-ক্যাটাগরির সব প্রোডাক্ট একসাথে নিয়ে আসার স্মার্ট কুয়েরি
        $categoryIds = [$category->id];
        
        if ($category->children->count() > 0) {
            $categoryIds = array_merge($categoryIds, $category->children->pluck('id')->toArray());
        }

        // ওই ক্যাটাগরিগুলোর সব প্রোডাক্ট লোড করা
        $products = Product::whereIn('category_id', $categoryIds)
                           ->latest()
                           ->get();

        // ৩. সাইডবার বা নেভবার ক্যাটাগরি লিস্ট (গ্লোবাল লেআউটের ব্যাকআপের জন্য)
        $categories = Category::whereNull('parent_id')
                              ->with('children')
                              ->get();

        // ৪. আপনার আসল ক্যাটাগরি ভিউ ফাইলটি ('categories.show') রিটার্ন করা হলো
        return view('categories.show', compact(
            'category',
            'products',
            'categories'
        ));
    }
}