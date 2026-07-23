<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class NailArtAccessoriesSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'nail-art-accessories')->first();

        if (!$category) {
            throw new \Exception("Category 'nail-art-accessories' not found. Run CategorySeeder first.");
        }

        // Delete old products
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            // 3D Heart Charm Set
            [
                'name' => '3D Heart Charm Set',
                'category_id' => $category->id,
                'price' => 350,
                'old_price' => 450,
                'discount' => 22,
                'rating' => 4.5,
                'image' => 'nail-art/3d-heart-charm.jpg',
                'description' => 'নখের সাজে কিউট হার্ট শেপ থ্রিডি চার্ম।',
                'ingredients' => 'এক্রাইলিক রেজিন',
                'usage' => 'গ্লু দিয়ে নখের উপরে সেট করুন।',
                'net_weight' => '১০ পিস',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nail Stone Mix Set
            [
                'name' => 'Nail Stone Mix Set',
                'category_id' => $category->id,
                'price' => 380,
                'old_price' => 480,
                'discount' => 21,
                'rating' => 4.4,
                'image' => 'nail-art/nail-stone-mix.jpg',
                'description' => 'বিভিন্ন সাইজের রঙিন স্টোন যা নখকে গর্জিয়াস লুক দেয়।',
                'ingredients' => 'কাচ ও ক্রিস্টাল',
                'usage' => 'টপ কোটের ওপর সাজিয়ে নিন।',
                'net_weight' => '১ বক্স',
                'care' => 'বাচ্চাদের নাগালের বাইরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Aurora Rose Flower Charms
            [
                'name' => 'Aurora Rose Flower Charms',
                'category_id' => $category->id,
                'price' => 420,
                'old_price' => 520,
                'discount' => 19,
                'rating' => 4.6,
                'image' => 'nail-art/aurora-rose-flower.jpg',
                'description' => 'অরোরা ইফেক্টসহ সুন্দর গোলাপ ফুল আকৃতির চার্ম।',
                'ingredients' => 'এক্রাইলিক',
                'usage' => 'ওয়েডিং বা পার্টি নেইল আর্টের জন্য সেরা।',
                'net_weight' => '১২ পিস',
                'care' => 'সরাসরি রোদ থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Bowknot Butterfly Charms
            [
                'name' => 'Bowknot Butterfly Charms',
                'category_id' => $category->id,
                'price' => 400,
                'old_price' => 500,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'nail-art/bowknot-butterfly.jpg',
                'description' => 'বাটারফ্লাই এবং বো-নট ডিজাইনের ট্রেন্ডি চার্ম।',
                'ingredients' => 'মেটাল ও রেজিন',
                'usage' => 'গ্লু দিয়ে নখের ওপর বসিয়ে দিন।',
                'net_weight' => '১০ পিস',
                'care' => 'শুষ্ক স্থানে সংরক্ষণ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 3D Bowknot Nail Charms
            [
                'name' => '3D Bowknot Nail Charms',
                'category_id' => $category->id,
                'price' => 360,
                'old_price' => 450,
                'discount' => 20,
                'rating' => 4.4,
                'image' => 'nail-art/3d-bowknot.jpg',
                'description' => 'সহজ ও ক্লাসি থ্রিডি বো-নট ডিজাইন।',
                'ingredients' => 'এক্রাইলিক প্লাস্টিক',
                'usage' => 'জেল পোলিশের ওপর ব্যবহার করুন।',
                'net_weight' => '৮ পিস',
                'care' => 'ব্যবহারের পর বক্সটি বন্ধ রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Pearl Nail Charms
            [
                'name' => 'Pearl Nail Charms',
                'category_id' => $category->id,
                'price' => 390,
                'old_price' => 490,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'nail-art/pearl-charms.jpg',
                'description' => 'উন্নত মানের মুক্তার ন্যায় নখের সাজ।',
                'ingredients' => 'ইমিটেশন পার্ল',
                'usage' => 'ওয়েডিং বা ইভেন্ট লুকের জন্য।',
                'net_weight' => '১৫ পিস',
                'care' => 'যত্ন সহকারে ব্যবহার করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Luxury AB Pearl Box
            [
                'name' => 'Luxury AB Pearl Box',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 650,
                'discount' => 20,
                'rating' => 4.6,
                'image' => 'nail-art/luxury-ab-pearls.jpg',
                'description' => 'প্রিমিয়াম কোয়ালিটি এবি পার্লের কালেকশন।',
                'ingredients' => 'সফট প্লাস্টিক ও গ্লস',
                'usage' => 'প্রফেশনাল নেইল আর্টের জন্য।',
                'net_weight' => '১ বক্স',
                'care' => 'خشক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nail Art Tool Kit
            [
                'name' => 'Nail Art Tool Kit',
                'category_id' => $category->id,
                'price' => 600,
                'old_price' => 750,
                'discount' => 20,
                'rating' => 4.7,
                'image' => 'nail-art/tool-kit.jpg',
                'description' => 'নেইল আর্টের জন্য প্রয়োজনীয় সব টুলসের কম্বো কিট।',
                'ingredients' => 'স্টেইনলেস স্টিল',
                'usage' => 'নেইল ডিজাইনিংয়ের সকল কাজে।',
                'net_weight' => '৫ পিস টুলস',
                'care' => 'ব্যবহারের পর পরিষ্কার করে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Beads & Rhinestone Mix
            [
                'name' => 'Beads & Rhinestone Mix',
                'category_id' => $category->id,
                'price' => 450,
                'old_price' => 560,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'nail-art/beads-rhinestone.jpg',
                'description' => 'বিডস এবং রাইনস্টোনের পারফেক্ট সংমিশ্রণ।',
                'ingredients' => 'কাচ ও প্লাস্টিক',
                'usage' => 'ক্রিয়েটিভ নেইল ডিজাইনের জন্য।',
                'net_weight' => '১ বক্স',
                'care' => 'ফেলে দেওয়া থেকে সাবধান থাকুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // SAVI White Pearl Set
            [
                'name' => 'SAVI White Pearl Set',
                'category_id' => $category->id,
                'price' => 480,
                'old_price' => 600,
                'discount' => 20,
                'rating' => 4.6,
                'image' => 'nail-art/savi-white-pearl.jpg',
                'description' => 'সাভি ব্র্যান্ডের সাদা মুক্তার চমৎকার সেট।',
                'ingredients' => 'ন্যাচারাল রেজিন',
                'usage' => 'বিয়ে বা ব্রাইডাল লুকের জন্য।',
                'net_weight' => '২০ পিস',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}