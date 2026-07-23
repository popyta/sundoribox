<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class MakeupRemoverSeeder extends Seeder
{
    public function run()
    {
        $category = Category::where('slug', 'makeup-remover')->first();

        if (!$category) {
            throw new \Exception("Category 'makeup-remover' not found. Please run CategorySeeder first.");
        }

        // Delete old products
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            // Top 3 Best Micellar Waters & Makeup Removers
            [
                'name' => 'Top 3 Best Micellar Waters & Makeup Removers',
                'category_id' => $category->id,
                'price' => 550,
                'old_price' => 750,
                'discount' => 27,
                'rating' => 5,
                'image' => 'makeup-remover/top3-micellar-waters.jpg',
                'description' => 'ওয়াটারপ্রুফ মেকআপ দূর করার জন্য সেরা ৩টি মাইসেলার ওয়াটারের সেট।',
                'ingredients' => 'মাইসেলস, পিউরিফাইড ওয়াটার, গ্লিসারিন',
                'usage' => 'তুলা বা প্যাড দিয়ে আলতো করে মুছে নিন।',
                'net_weight' => '২০০ মিলি',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Makeup Remover Wipes & Liquid Removers
            [
                'name' => 'Makeup Remover Wipes & Liquid Removers for Clean & Fresh Skin',
                'category_id' => $category->id,
                'price' => 480,
                'old_price' => 700,
                'discount' => 31,
                'rating' => 4.5,
                'image' => 'makeup-remover/wipes-liquid-removers.jpg',
                'description' => 'সহজেই মেকআপ পরিষ্কার করার জন্য ওয়াইপস এবং লিকুইড রিমুভারের কম্বো।',
                'ingredients' => 'অ্যালোভেরা এক্সট্রাক্ট, ভিটামিন-ই',
                'usage' => 'ফেসের মেকআপ পরিষ্কার করতে ব্যবহার করুন।',
                'net_weight' => '২৫ টি ওয়াইপস + ১০০ মিলি লিকুইড',
                'care' => 'ব্যবহারের পর প্যাকেট ভালোমতো সিল করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Premium Makeup Remover Wipes & Liquid Cleansers
            [
                'name' => 'Premium Makeup Remover Wipes & Liquid Cleansers',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 900,
                'discount' => 28,
                'rating' => 5,
                'image' => 'makeup-remover/premium-wipes-liquid.jpg',
                'description' => 'স্কিনকে হাইড্রেটেড রেখে মেকআপ তুলে ফেলার প্রিমিয়াম সমাধান।',
                'ingredients' => 'মাইসেলস, ন্যাচারাল অয়েল',
                'usage' => 'ফুল ফেস ক্লিনজিংয়ের জন্য।',
                'net_weight' => '১৫০ মিলি + ৩০ টি ওয়াইপস',
                'care' => 'সরাসরি সূর্যের আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Makeup Remover Collection – Bepriencess BD
            [
                'name' => 'Makeup Remover Collection – Bepriencess BD',
                'category_id' => $category->id,
                'price' => 700,
                'old_price' => 950,
                'discount' => 26,
                'rating' => 5,
                'image' => 'makeup-remover/bepriencess-collection.jpg',
                'description' => 'বেপ্রিন্সেস বিডির স্পেশাল মেকআপ রিমুভার কালেকশন।',
                'ingredients' => 'সফট ক্লিনজিং এজেন্ট, মিনারেল ওয়াটার',
                'usage' => 'সব ধরনের মেকআপ তোলার জন্য।',
                'net_weight' => '২৫০ মিলি',
                'care' => 'শুষ্ক স্থানে সংরক্ষণ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // CeraVe Eye Makeup Remover
            [
                'name' => 'CeraVe Eye Makeup Remover – Gentle & Effective Care',
                'category_id' => $category->id,
                'price' => 680,
                'old_price' => 900,
                'discount' => 24,
                'rating' => 5,
                'image' => 'makeup-remover/cerave-eye.jpg',
                'description' => 'চোখের সংবেদনশীল ত্বকের জন্য সিরাভি-এর জেন্টল আই মেকআপ রিমুভার।',
                'ingredients' => 'সিরামাইডস, হায়ালুরোনিক অ্যাসিড',
                'usage' => 'চোখের মেকআপের ওপর দিয়ে আলতো করে মুছুন।',
                'net_weight' => '১৫০ মিলি',
                'care' => 'চোখের ভেতর যেন না যায় সাবধান থাকুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Clinique Take The Day Off Makeup Remover
            [
                'name' => 'Clinique Take The Day Off Makeup Remover – 4.2 oz',
                'category_id' => $category->id,
                'price' => 720,
                'old_price' => 950,
                'discount' => 24,
                'rating' => 5,
                'image' => 'makeup-remover/clinique-takeoff.jpg',
                'description' => 'দীর্ঘস্থায়ী মেকআপ সহজেই রিমুভ করার জন্য ক্লিনিক-এর সেরা পণ্য।',
                'ingredients' => 'সফট অয়েল বেসড ফর্মুলা',
                'usage' => 'ভালোভাবে ঝাকিয়ে ব্যবহার করুন।',
                'net_weight' => '১২৫ মিলি',
                'care' => 'ক্যাপ টাইট করে আটকে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}