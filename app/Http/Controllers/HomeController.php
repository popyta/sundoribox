<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Offer;

class HomeController extends Controller
{
    public function index($slug = null)
    {
        /* =======================
            PRODUCTS
        ======================== */
        if ($slug) {
            $category = Category::where('slug', $slug)->firstOrFail();
            $products = Product::where('category_id', $category->id)->get();
        } else {
            $products = Product::all();
        }

        /* =======================
            BANNERS
        ======================== */
        $banners = Banner::latest()->take(5)->get();

        /* =======================
            PRODUCT SECTIONS
        ======================== */
        $popularProducts = Product::where('is_trending', 1)
            ->latest()
            ->take(8)
            ->get();

        $newProducts = Product::latest()
            ->take(8)
            ->get();

        $trendingProducts = Product::where('is_trending', 1)
            ->latest()
            ->take(8)
            ->get();

        /* =======================
            OFFERS
        ======================== */
        $offers = Offer::latest()
            ->take(6)
            ->get();

        /* =======================
            RETURN VIEW
        ======================== */
        // নোট: 'categories' এখান থেকে বাদ দেওয়া হয়েছে কারণ এটি এখন AppServiceProvider দিয়ে সব পেজে অটোমেটিক চলে যাচ্ছে।
        return view('home', compact(
            'products',
            'banners',
            'popularProducts',
            'newProducts',
            'trendingProducts',
            'offers'
        ));
    }
}