<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * প্রোডাক্ট ডিটেইলস পেজ
     */
    public function showProductPage($id)
    {
        // প্রোডাক্টের সাথে ক্যাটাগরি এবং রিভিউ রিলেশন লোড করা
        $product = Product::with(['category', 'reviews.user', 'reviews.reactions'])->findOrFail($id);

        // সাইডবার মেনুর জন্য মেইন ক্যাটাগরি
        $categories = Category::whereNull('parent_id')->with('children')->get();

        // সিমিলার প্রোডাক্টস (একই ক্যাটাগরির অন্যান্য প্রোডাক্ট)
        $similarProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        // ভিউ পাথটি আপনার ফোল্ডার স্ট্রাকচার অনুযায়ী সেট করা হয়েছে 
        // (যদি ফাইলটি resources/views/product/product_details.blade.php তে থাকে)
        return view('product_details', compact('product', 'categories', 'similarProducts'));
    }

    /**
     * অল প্রোডাক্টস পেজ
     */
    public function index()
    {
        $products = Product::latest()->paginate(16);
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * ক্যাটাগরি অনুযায়ী প্রোডাক্ট ফিল্টার
     */
    public function category($slug)
    {
        $category = Category::with(['children', 'products'])->where('slug', $slug)->firstOrFail();
        $products = $category->products()->paginate(16);
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('categories.show', compact('category', 'products', 'categories'));
    }

    /**
     * সার্চ ফাংশনালিটি
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $categories = Category::whereNull('parent_id')->with('children')->get();
        
        $products = Product::where('name', 'LIKE', "%{$query}%")
                            ->orWhere('sku', 'LIKE', "%{$query}%")
                            ->paginate(16);

        return view('products.search', compact('products', 'query', 'categories'));
    }
}