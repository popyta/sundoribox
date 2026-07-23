<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class MoisturizerSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'moisturizer')->first();

        if (!$category) {
            throw new \Exception("Category 'moisturizer' not found. Run CategorySeeder first.");
        }

        // Delete old products
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            // 1. Cerave Daily Moisturizing Lotion
            [
                'name' => 'Cerave Daily Moisturizing Lotion',
                'category_id' => $category->id,
                'price' => 550,
                'old_price' => 700,
                'discount' => 21,
                'rating' => 5,
                'image' => 'moisturizer/cerave-daily.jpg',
                'description' => 'হালকা ও নন-গ্রিজি ফর্মুলা যা সারাদিন ত্বককে হাইড্রেটেড রাখে।',
                'ingredients' => 'সিরামাইডস, হায়ালুরোনিক অ্যাসিড',
                'usage' => 'প্রতিদিন সকালে ও রাতে পরিষ্কার ত্বকে ব্যবহার করুন।',
                'net_weight' => '২৩৬ মিলি',
                'care' => 'সরাসরি সূর্যের আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 2. CeraVe Moisturizing Cream
            [
                'name' => 'CeraVe Moisturizing Cream',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 850,
                'discount' => 23,
                'rating' => 5,
                'image' => 'moisturizer/cerave-cream.jpg',
                'description' => 'শুষ্ক ও খুব শুষ্ক ত্বকের জন্য একটি গভীর ময়েশ্চারাইজিং ক্রিম।',
                'ingredients' => 'এমভিই টেকনোলজি, সিরামাইডস',
                'usage' => 'প্রয়োজন অনুযায়ী সারা শরীরে ব্যবহার করুন।',
                'net_weight' => '১৭০ গ্রাম',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 3. CeraVe Moisturizing Cream Intensive
            [
                'name' => 'CeraVe Moisturizing Cream Intensive',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 850,
                'discount' => 23,
                'rating' => 5,
                'image' => 'moisturizer/cerave-cream-2.jpg',
                'description' => 'ইন্টেনসিভ কেয়ারের জন্য সেরা ময়েশ্চারাইজার।',
                'ingredients' => 'সিরামাইডস, গ্লিসারিন',
                'usage' => 'শুষ্ক স্থানে আলতো করে লাগান।',
                'net_weight' => '১৭০ গ্রাম',
                'care' => 'ভালোভাবে মুখ বন্ধ রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 4. Cetaphil Moisturizing Cream
            [
                'name' => 'Cetaphil Moisturizing Cream Dry To Normal Sensitive Skin',
                'category_id' => $category->id,
                'price' => 600,
                'old_price' => 800,
                'discount' => 25,
                'rating' => 5,
                'image' => 'moisturizer/cetaphil-dry-normal.jpg',
                'description' => 'সেনসিটিভ ত্বকের জন্য ডার্মাটোলজিস্ট পরীক্ষিত ময়েশ্চারাইজার।',
                'ingredients' => 'গ্লিসারিন, ভিটামিন বি৩, বি৫',
                'usage' => 'গোসলের পর আর্দ্র ত্বকে ব্যবহার করুন।',
                'net_weight' => '১০০ গ্রাম',
                'care' => 'শুষ্ক স্থানে সংরক্ষণ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 5. Cetaphil Daily Facial Moisturizer
            [
                'name' => 'Cetaphil Daily Facial Moisturizer',
                'category_id' => $category->id,
                'price' => 580,
                'old_price' => 750,
                'discount' => 23,
                'rating' => 4.5,
                'image' => 'moisturizer/cetaphil-daily.jpg',
                'description' => 'প্রতিদিনের ব্যবহারের জন্য হালকা ফেস ময়েশ্চারাইজার।',
                'ingredients' => 'ময়েশ্চারাইজিং কমপ্লেক্স',
                'usage' => 'প্রতিদিন ফেসওয়াশের পর ব্যবহার করুন।',
                'net_weight' => '১১৮ মিলি',
                'care' => 'শিশুদের নাগালের বাইরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 6. Deconstruct Oil-Free Moisturizer
            [
                'name' => 'Deconstruct Oil-Free Moisturizer',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 700,
                'discount' => 26,
                'rating' => 4,
                'image' => 'moisturizer/deconstruct-oil-free.jpg',
                'description' => 'তৈলাক্ত ও অ্যাকনে প্রবণ ত্বকের জন্য অয়েল-ফ্রি ময়েশ্চারাইজার।',
                'ingredients' => 'ম্যাটিফাইং এজেন্ট, ভিটামিন-ই',
                'usage' => 'পরিষ্কার মুখে অল্প পরিমাণে লাগান।',
                'net_weight' => '৫০ গ্রাম',
                'care' => 'আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 7. Dot & Key Ceramide
            [
                'name' => 'Dot & Key Ceramide',
                'category_id' => $category->id,
                'price' => 560,
                'old_price' => 750,
                'discount' => 25,
                'rating' => 5,
                'image' => 'moisturizer/dot-key-ceramide.jpg',
                'description' => 'ত্বকের সুরক্ষা স্তর শক্তিশালী করার জন্য সিরামাইড ময়েশ্চারাইজার।',
                'ingredients' => 'সিরামাইডস, প্রোবায়োটিকস',
                'usage' => 'প্রতিদিন দুইবার ব্যবহার করুন।',
                'net_weight' => '৬০ গ্রাম',
                'care' => 'ঠান্ডা স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 8. FixDerma Moisturizing Cream
            [
                'name' => 'FixDerma Moisturizing Cream',
                'category_id' => $category->id,
                'price' => 500,
                'old_price' => 680,
                'discount' => 26,
                'rating' => 4,
                'image' => 'moisturizer/fixderma-cream.jpg',
                'description' => 'ত্বককে নরম ও নমনীয় করতে কার্যকর ক্রিম।',
                'ingredients' => 'ইউরিয়া, ল্যাকটিক অ্যাসিড',
                'usage' => 'শুষ্ক ত্বকে নিয়মিত ব্যবহার করুন।',
                'net_weight' => '৭৫ গ্রাম',
                'care' => 'ক্যাপ টাইট করে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 9. Pond's Dry Skin Facial Moisturizer
            [
                'name' => 'Pond\'s Dry Skin Facial Moisturizer',
                'category_id' => $category->id,
                'price' => 450,
                'old_price' => 600,
                'discount' => 25,
                'rating' => 4,
                'image' => 'moisturizer/ponds-dry.jpg',
                'description' => 'শুষ্ক ত্বকের জন্য গভীর পুষ্টি প্রদানকারী ময়েশ্চারাইজার।',
                'ingredients' => 'গ্লিসারিন, এসেনশিয়াল অয়েল',
                'usage' => 'রাতে ঘুমানোর আগে ব্যবহার করুন।',
                'net_weight' => '১১১ গ্রাম',
                'care' => 'শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 10. Simple Hydrating Light Moisturizer
            [
                'name' => 'Simple Hydrating Light Moisturizer',
                'category_id' => $category->id,
                'price' => 400,
                'old_price' => 550,
                'discount' => 27,
                'rating' => 4,
                'image' => 'moisturizer/simple-light.jpg',
                'description' => 'হালকা ও দ্রুত শোষিত হওয়ার মতো ময়েশ্চারাইজার।',
                'ingredients' => 'ভিটামিন বি৫, ই-ভিটামিন',
                'usage' => 'সব ধরনের ত্বকে ব্যবহারযোগ্য।',
                'net_weight' => '১২৫ মিলি',
                'care' => 'ব্যবহারের পর মুখ বন্ধ রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 11. Simple Kind to Skin Rich Moisturizer
            [
                'name' => 'Simple Kind to Skin Rich Moisturizer',
                'category_id' => $category->id,
                'price' => 450,
                'old_price' => 600,
                'discount' => 25,
                'rating' => 4,
                'image' => 'moisturizer/simple-rich.jpg',
                'description' => 'ত্বককে ডিপ কন্ডিশনিং করে সারাদিন নরম রাখে।',
                'ingredients' => 'বিসাকোবল, গ্লিসারিন',
                'usage' => 'ফেসওয়াশ করার পর ব্যবহার করুন।',
                'net_weight' => '১২৫ মিলি',
                'care' => 'সরাসরি তাপ থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 12. Skin Cafe All-Day Moisturizer
            [
                'name' => 'Skin Cafe All-Day Moisturizer With Niacinamide',
                'category_id' => $category->id,
                'price' => 480,
                'old_price' => 650,
                'discount' => 26,
                'rating' => 5,
                'image' => 'moisturizer/skin-cafe.jpg',
                'description' => 'উজ্জ্বল ত্বকের জন্য নায়াসিনামাইড সমৃদ্ধ ময়েশ্চারাইজার।',
                'ingredients' => 'নায়াসিনামাইড, অ্যালোভেরা',
                'usage' => 'দিনের শুরুতে ব্যবহার করুন।',
                'net_weight' => '৫০ গ্রাম',
                'care' => 'ঠান্ডা স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 13. Vanicream™ Moisturizing Cream
            [
                'name' => 'Vanicream™ Moisturizing Cream',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 700,
                'discount' => 26,
                'rating' => 5,
                'image' => 'moisturizer/vanicream.jpg',
                'description' => 'অতি সংবেদনশীল ও অ্যালার্জি প্রবণ ত্বকের জন্য সেরা।',
                'ingredients' => 'পিউরিফাইড ওয়াটার, পেট্রোলাটাম',
                'usage' => 'প্রয়োজন অনুযায়ী সারা শরীরে লাগান।',
                'net_weight' => '১০০ গ্রাম',
                'care' => 'শিশুদের নাগালের বাইরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 14. Vitamin C Sunscreen with Ceramide
            [
                'name' => 'Vitamin C Sunscreen with Ceramide',
                'category_id' => $category->id,
                'price' => 550,
                'old_price' => 750,
                'discount' => 27,
                'rating' => 4.5,
                'image' => 'moisturizer/vit-c-sunscreen.jpg',
                'description' => 'ময়েশ্চারাইজারের পাশাপাশি সূর্যের আলো থেকে সুরক্ষা দেয়।',
                'ingredients' => 'ভিটামিন সি, সিরামাইডস',
                'usage' => 'বাইরে যাওয়ার ১৫ মিনিট আগে ব্যবহার করুন।',
                'net_weight' => '৫০ মিলি',
                'care' => 'সরাসরি রোদে দীর্ঘক্ষণ রাখবেন না।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}