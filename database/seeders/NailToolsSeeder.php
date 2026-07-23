<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class NailToolsSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'nail-tools')->first();

        if (!$category) {
            throw new \Exception("Category 'nail-tools' not found. Run CategorySeeder first.");
        }

        // Delete old products
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            // Affordable Nail Cutter
            [
                'name' => 'Affordable Nail Cutter',
                'category_id' => $category->id,
                'price' => 80,
                'old_price' => 100,
                'discount' => 20,
                'rating' => 4.4,
                'image' => 'nail-tools/affordable-nail-cutter.jpg',
                'description' => 'নখ কাটার জন্য সাশ্রয়ী এবং মজবুত নেইল কাটার।',
                'ingredients' => 'স্টেইনলেস স্টিল',
                'usage' => 'নখ ট্রিম করতে ব্যবহার করুন।',
                'net_weight' => '১টি',
                'care' => 'ব্যবহারের পর পরিষ্কার রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Best Nail Tools
            [
                'name' => 'Best Nail Tools',
                'category_id' => $category->id,
                'price' => 250,
                'old_price' => 300,
                'discount' => 17,
                'rating' => 4.6,
                'image' => 'nail-tools/best-nail-tools.jpg',
                'description' => 'প্রফেশনাল নেইল কেয়ারের জন্য সেরা টুলস সেট।',
                'ingredients' => 'মেটাল',
                'usage' => 'ম্যানিকিউর ও পেডিকিউর এর কাজে।',
                'net_weight' => '৩ পিস সেট',
                'care' => 'শুকনো স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nail & Cuticle Care
            [
                'name' => 'Nail & Cuticle Care',
                'category_id' => $category->id,
                'price' => 200,
                'old_price' => 250,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'nail-tools/nail-cuticle-care.jpg',
                'description' => 'কিউটিকল পরিষ্কার এবং নখের যত্নে উপযোগী।',
                'ingredients' => 'স্টেইনলেস স্টিল ও রাবার',
                'usage' => 'কিউটিকল পুশ ও রিমুভ করতে।',
                'net_weight' => '১টি',
                'care' => 'বাচ্চাদের থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nail Care Tools
            [
                'name' => 'Nail Care Tools',
                'category_id' => $category->id,
                'price' => 180,
                'old_price' => 220,
                'discount' => 18,
                'rating' => 4.4,
                'image' => 'nail-tools/nail-care-tools.jpg',
                'description' => 'নখ শেপ করার জন্য বেসিক নেইল কেয়ার টুলস।',
                'ingredients' => 'মেটাল ও প্লাস্টিক',
                'usage' => 'নখ ফাইল ও শেপিংয়ের জন্য।',
                'net_weight' => '২ পিস',
                'care' => 'পরিষ্কার ও শুকনো রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nails Tools Set
            [
                'name' => 'Nails Tools Set',
                'category_id' => $category->id,
                'price' => 300,
                'old_price' => 350,
                'discount' => 15,
                'rating' => 4.5,
                'image' => 'nail-tools/nails-tools-set.jpg',
                'description' => 'কমপ্লিট নেইল আর্ট এবং কেয়ার সেট।',
                'ingredients' => 'স্টেইনলেস স্টিল',
                'usage' => 'বাসায় প্রফেশনাল কেয়ারের জন্য।',
                'net_weight' => '৫ পিস',
                'care' => 'ব্যবহার শেষে বক্সে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tool Nail Online
            [
                'name' => 'Tool Nail Online',
                'category_id' => $category->id,
                'price' => 150,
                'old_price' => 180,
                'discount' => 17,
                'rating' => 4.3,
                'image' => 'nail-tools/tool-nail-online.jpg',
                'description' => 'নখ পরিষ্কার ও সাইজ করার সহজ টুল।',
                'ingredients' => 'মেটাল',
                'usage' => 'নখ পরিষ্কারের কাজে।',
                'net_weight' => '১টি',
                'care' => 'জং থেকে বাঁচাতে শুকনো রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Tweezerman Nail Tools
            [
                'name' => 'Tweezerman Nail Tools',
                'category_id' => $category->id,
                'price' => 400,
                'old_price' => 450,
                'discount' => 11,
                'rating' => 4.7,
                'image' => 'nail-tools/tweezerman-nail-tools.jpg',
                'description' => 'প্রিমিয়াম কোয়ালিটি নেইল টুলস যা দীর্ঘস্থায়ী।',
                'ingredients' => 'হাই গ্রেড স্টিল',
                'usage' => 'প্রফেশনাল ম্যানিকিউর টুল।',
                'net_weight' => '২ পিস',
                'care' => 'সতর্কতার সাথে ব্যবহার করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // HighGrade Nail Clipper
            [
                'name' => 'HighGrade Nail Clipper',
                'category_id' => $category->id,
                'price' => 350,
                'old_price' => 400,
                'discount' => 12,
                'rating' => 4.6,
                'image' => 'nail-tools/highgrade-nail-clipper.jpg',
                'description' => 'খুবই ধারালো এবং প্রিমিয়াম ফিনিশিংয়ের নেইল ক্লিপার।',
                'ingredients' => 'কার্বন স্টিল',
                'usage' => 'নখ কাটার জন্য।',
                'net_weight' => '১টি',
                'care' => 'ব্যবহারের পর মুছে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Nail Cutter & Clippers
            [
                'name' => 'Nail Cutter & Clippers',
                'category_id' => $category->id,
                'price' => 300,
                'old_price' => 360,
                'discount' => 17,
                'rating' => 4.5,
                'image' => 'nail-tools/nail-cutter-clippers.jpg',
                'description' => 'ডাবল প্যাকেজে নেইল কাটার এবং ক্লিপার সেট।',
                'ingredients' => 'স্টেইনলেস স্টিল',
                'usage' => 'হাতের ও পায়ের নখের যত্নে।',
                'net_weight' => '২ পিস সেট',
                'care' => 'শুকনো স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}