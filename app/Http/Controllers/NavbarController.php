<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // ক্যাটাগরি মডেলটি ইমপোর্ট করতে হবে

class NavbarController extends Controller
{
    public function index()
    {
        // শুধুমাত্র মেইন ক্যাটাগরিগুলো (যাদের parent_id নেই) এবং তাদের চাইল্ড ক্যাটাগরিগুলো নিয়ে আসা হচ্ছে
        $categories = Category::whereNull('parent_id')
                                ->with('children')
                                ->get();

        // ভিউতে 'categories' ডেটা পাঠানো হচ্ছে
        return view('welcome', compact('categories'));
    }
}