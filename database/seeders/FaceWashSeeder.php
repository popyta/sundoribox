<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class FaceWashSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'face-wash')->first();

        if (!$category) {
            throw new \Exception("Category 'face-wash' not found. Run CategorySeeder first.");
        }

        // বিদ্যমান ডাটা মুছে নতুন করে সিড করা
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            [
                'name' => 'Conatural Acne Face Wash',
                'category_id' => $category->id,
                'price' => 450,
                'old_price' => 650,
                'discount' => 30,
                'rating' => 5,
                'image' => 'face-wash/acne-face-wash-tea-tree-neem-conatural.jpg',
                'description' => 'টি-ট্রি এবং নিম সমৃদ্ধ এই ফেসওয়াশটি ব্রণের জীবাণু ধ্বংস করে ত্বককে গভীরভাবে পরিষ্কার করে।',
                'ingredients' => 'টি-ট্রি অয়েল, নিম নির্যাস, অ্যালোভেরা।',
                'usage' => 'ভেজা মুখে অল্প পরিমাণে নিয়ে আলতো করে ম্যাসাজ করুন এবং ধুয়ে ফেলুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Acne Plus Face Wash',
                'category_id' => $category->id,
                'price' => 380,
                'old_price' => 550,
                'discount' => 31,
                'rating' => 4,
                'image' => 'face-wash/acne-plus-face-wash.jpg',
                'description' => 'ব্রণ প্রবণ ত্বকের জন্য আদর্শ একটি ফেসওয়াশ যা অতিরিক্ত তেল নিয়ন্ত্রণ করে।',
                'ingredients' => 'স্যালিসাইলিক অ্যাসিড, গ্লিসারিন।',
                'usage' => 'প্রতিদিন সকালে ও রাতে ব্যবহার করুন।',
                'net_weight' => '৮০ মিলি',
                'care' => 'সরাসরি রোদ থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beetroot Hydrating Face Wash',
                'category_id' => $category->id,
                'price' => 420,
                'old_price' => 600,
                'discount' => 30,
                'rating' => 5,
                'image' => 'face-wash/beetroot-face-wash-glycerin.jpg',
                'description' => 'বিটমূলের নির্যাস এবং গ্লিসারিন সমৃদ্ধ যা ত্বককে নরম ও হাইড্রেটেড রাখে।',
                'ingredients' => 'বিটমূল নির্যাস, গ্লিসারিন, ভিটামিন ই।',
                'usage' => 'মুখে লাগিয়ে ১ মিনিট ম্যাসাজ করে ধুয়ে ফেলুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'শিশুদের থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Plum Green Tea Pore Cleansing Face Wash',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 750,
                'discount' => 31,
                'rating' => 5,
                'image' => 'face-wash/plum-green-tea-pore-cleansing.jpg',
                'description' => 'গ্রিন টি সমৃদ্ধ এই ফেসওয়াশটি ত্বকের পোরস বা লোমকূপ পরিষ্কার করে ব্রণ প্রতিরোধে দারুণ কার্যকর।',
                'ingredients' => 'গ্রিন টি নির্যাস, গ্লাইকোলিক অ্যাসিড।',
                'usage' => 'ভেজা ত্বকে ব্যবহার করে ভালোভাবে পানি দিয়ে ধুয়ে ফেলুন।',
                'net_weight' => '৭৫ মিলি',
                'care' => 'চোখের সংস্পর্শ এড়িয়ে চলুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Salicylic Acid & Cica Face Wash',
                'category_id' => $category->id,
                'price' => 480,
                'old_price' => 700,
                'discount' => 31,
                'rating' => 5,
                'image' => 'face-wash/salicylic-acid-niacinamide-cica.jpg',
                'description' => 'নিয়াসিনামাইড ও সিকা সমৃদ্ধ, যা ত্বকের দাগ ও ব্রণ দূর করতে সাহায্য করে।',
                'ingredients' => 'স্যালিসাইলিক অ্যাসিড, নিয়াসিনামাইড, সিয়া পাতা।',
                'usage' => 'দিনের শুরুতে ব্যবহার করুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'ব্যবহারের পর ঢাকনা আটকে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pond’s Bright Beauty Face Wash',
                'category_id' => $category->id,
                'price' => 260,
                'old_price' => 350,
                'discount' => 26,
                'rating' => 4,
                'image' => 'face-wash/ponds-bright-beauty.jpg',
                'description' => 'ত্বককে উজ্জ্বল ও প্রাণবন্ত করতে পন্ডস-এর জনপ্রিয় ফেসওয়াশ।',
                'ingredients' => 'ভিটামিন বি৩, গ্লিসারিন।',
                'usage' => 'প্রতিদিন ব্যবহারযোগ্য।',
                'net_weight' => '৫০ গ্রাম',
                'care' => 'শীতল স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'WOW Anti-Acne Neem Gel Face Wash',
                'category_id' => $category->id,
                'price' => 490,
                'old_price' => 690,
                'discount' => 29,
                'rating' => 4.5,
                'image' => 'face-wash/wow-anti-acne-neem-gel.jpg',
                'description' => 'জেল বেসড এই ফেসওয়াশটি ত্বকের গভীরে গিয়ে ময়লা পরিষ্কার করে।',
                'ingredients' => 'নিম নির্যাস, টি-ট্রি অয়েল, ক্যালেন্ডুলা।',
                'usage' => 'হাতে নিয়ে ফেনা তৈরি করে মুখে ম্যাসাজ করুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'সরাসরি সূর্যালোক থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Simple Skincare Face Wash',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 720,
                'discount' => 28,
                'rating' => 5,
                'image' => 'face-wash/simple-skincare.jpg',
                'description' => 'সংবেদনশীল ত্বকের জন্য অত্যন্ত মৃদু এবং কার্যকর একটি ফেসওয়াশ।',
                'ingredients' => 'প্রো-ভিটামিন বি৫, ভিটামিন ই।',
                'usage' => 'সকালে ও রাতে ব্যবহার করুন।',
                'net_weight' => '১৫০ মিলি',
                'care' => 'আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}