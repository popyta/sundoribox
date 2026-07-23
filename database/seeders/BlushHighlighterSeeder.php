<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class BlushHighlighterSeeder extends Seeder
{
    public function run()
    {
        $category = Category::where('slug', 'blush-and-highlighter')->first();

        if (!$category) {
            $this->command->error('Category "blush-and-highlighter" not found!');
            return;
        }

        // পুরনো ডাটা মুছে নতুন ডাটা ইনসার্ট করা হচ্ছে
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            [
                'name' => 'Focallure Face Highlighter & Contour Stick (FA01) – 6g',
                'category_id' => $category->id,
                'price' => 700,
                'old_price' => 950,
                'discount' => 26,
                'rating' => 5,
                'image' => 'blush-highlighter/focallure-fa01.jpg',
                'description' => 'ডুয়াল এন্ডেড কনট্যুর এবং হাইলাইটার স্টিক, যা মুখকে শার্প লুক দেয়।',
                'ingredients' => 'মিকা, বিসওয়াক্স, ভিটামিন ই।',
                'usage' => 'গাল ও নাকের হাড়ের উপর ব্যবহার করুন।',
                'net_weight' => '৬ গ্রাম',
                'care' => 'ব্যবহারের পর ক্যাপ শক্ত করে লাগিয়ে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beauty Glazed Velvet Super Matte Lip & Cheek Mud',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 900,
                'discount' => 28,
                'rating' => 4.5,
                'image' => 'blush-highlighter/beautyglazed-lip-cheek.jpg',
                'description' => 'ঠোঁট ও গালে ব্যবহারের জন্য ভেলভেটি ম্যাট ফিনিশিং মুড।',
                'ingredients' => 'মিনারেল অয়েল, ডাইমেথিকোন।',
                'usage' => 'অল্প পরিমাণ নিয়ে ড্যাব করে ব্লেন্ড করুন।',
                'net_weight' => '৫ গ্রাম',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beauty Glazed Velvet Liquid Blush',
                'category_id' => $category->id,
                'price' => 580,
                'old_price' => 820,
                'discount' => 29,
                'rating' => 4,
                'image' => 'blush-highlighter/beautyglazed-liquid-blush.jpg',
                'description' => 'ত্বকে ন্যাচারাল পিংক আভা দেওয়ার জন্য লিকুইড ব্লাশ।',
                'ingredients' => 'গ্লিসারিন, পিগমেন্টস।',
                'usage' => 'অ্যাপ্লিকেটর দিয়ে গালে ডট দিয়ে ব্লেন্ড করুন।',
                'net_weight' => '১০ মিলি',
                'care' => 'সরাসরি রোদ থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'PINKFLASH Chic In Cheek Blush (PFF01)',
                'category_id' => $category->id,
                'price' => 600,
                'old_price' => 850,
                'discount' => 29,
                'rating' => 5,
                'image' => 'blush-highlighter/pinkflash-pff01.jpg',
                'description' => 'উজ্জ্বল পিগমেন্টযুক্ত পাউডার ব্লাশ যা দীর্ঘক্ষণ স্থায়ী হয়।',
                'ingredients' => 'ট্যালক, মাইকা, আয়রন অক্সাইড।',
                'usage' => 'ব্লাশ ব্রাশ দিয়ে গালে আলতো করে লাগান।',
                'net_weight' => '৪ গ্রাম',
                'care' => 'প্যাকেট শক্ত করে আটকান।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Focallure Hangover Red Wine Blusher (FA89) – 5g',
                'category_id' => $category->id,
                'price' => 620,
                'old_price' => 880,
                'discount' => 30,
                'rating' => 4.5,
                'image' => 'blush-highlighter/focallure-fa89.jpg',
                'description' => 'রেড ওয়াইন শেডের ন্যাচারাল ফিনিশিং ব্লাশার।',
                'ingredients' => 'ভিটামিন সি, প্রাকৃতিক নির্যাস।',
                'usage' => 'চিকবোনসে অ্যাপ্লাই করে ব্লেন্ড করুন।',
                'net_weight' => '৫ গ্রাম',
                'care' => 'শিশুদের থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'W7 The Bronzer – Matte Finish – 14g',
                'category_id' => $category->id,
                'price' => 550,
                'old_price' => 800,
                'discount' => 31,
                'rating' => 4,
                'image' => 'blush-highlighter/w7-bronzer.jpg',
                'description' => 'পারফেক্ট ম্যাট ফিনিশ ব্রোঞ্জার যা সান-কিসড লুক দেয়।',
                'ingredients' => 'ম্যাটিফাইং পাউডার, পিগমেন্ট।',
                'usage' => 'কনট্যুরিং ব্রাশ ব্যবহার করুন।',
                'net_weight' => '১৪ গ্রাম',
                'care' => 'শুকনো স্থানে সংরক্ষণ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Focallure Blush & Highlighter Palette (FA26) – 10.5g',
                'category_id' => $category->id,
                'price' => 950,
                'old_price' => 1200,
                'discount' => 21,
                'rating' => 5,
                'image' => 'blush-highlighter/focallure-fa26.jpg',
                'description' => 'ব্লাশ এবং হাইলাইটারের কম্বো প্যালেট, যা প্রতিদিনের সাজের জন্য সেরা।',
                'ingredients' => 'হাই-পিগমেন্টেড পাউডার।',
                'usage' => 'প্রয়োজন অনুযায়ী মিক্স করে ব্যবহার করুন।',
                'net_weight' => '১০.৫ গ্রাম',
                'care' => 'প্যালেটটি সাবধানে ব্যবহার করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Technic Mega Blush – Matte Finish – 11.2g',
                'category_id' => $category->id,
                'price' => 580,
                'old_price' => 820,
                'discount' => 29,
                'rating' => 4,
                'image' => 'blush-highlighter/technic-mega-blush.jpg',
                'description' => 'মেগা পিগমেন্ট সমৃদ্ধ ম্যাট ব্লাশ যা ত্বকে সতেজতা আনে।',
                'ingredients' => 'মাইকা, ডাইমেথিকোন।',
                'usage' => 'গাল বা চিকসে ব্যবহার করুন।',
                'net_weight' => '১১.২ গ্রাম',
                'care' => 'আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Technic Mega Glow Highlighter Palette – 10g',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 900,
                'discount' => 28,
                'rating' => 5,
                'image' => 'blush-highlighter/technic-mega-glow.jpg',
                'description' => 'মেগা গ্লো হাইলাইটার প্যালেট যা ত্বকে এক অসাধারণ উজ্জ্বলতা দেয়।',
                'ingredients' => 'সিমার পিগমেন্টস, ট্যালক।',
                'usage' => 'উঁচু অংশে হাইলাইটার ব্রাশ দিয়ে ব্যবহার করুন।',
                'net_weight' => '১০ গ্রাম',
                'care' => 'শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('Blush & Highlighter products seeded successfully!');
    }
}