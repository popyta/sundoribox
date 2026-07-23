<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'perfume')->first();

        if (!$category) {
            throw new \Exception("Category 'perfume' not found. Run CategorySeeder first.");
        }

        // clean old perfume products
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            [
                'name' => 'Luxury Perfume Collection',
                'category_id' => $category->id,
                'price' => 1800,
                'old_price' => 2200,
                'discount' => 18,
                'rating' => 4.6,
                'image' => 'perfume/luxury-perfume-collection.jpg',
                'description' => 'দীর্ঘস্থায়ী সুগন্ধি যা আপনাকে দেবে প্রিমিয়াম অনুভূতি।',
                'ingredients' => 'ইথাইল অ্যালকোহল, সুগন্ধি এসেন্স',
                'usage' => 'পালস পয়েন্টে স্প্রে করুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'সরাসরি রোদ থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dior Fragrance Collection',
                'category_id' => $category->id,
                'price' => 3500,
                'old_price' => 4200,
                'discount' => 17,
                'rating' => 4.8,
                'image' => 'perfume/dior-fragrance-collection.jpg',
                'description' => 'বিশ্বখ্যাত ব্র্যান্ডের স্টাইলিশ এবং লাক্সারি সুগন্ধি।',
                'ingredients' => 'প্রাকৃতিক নির্যাস ও ফিক্সাটিভ',
                'usage' => 'পোশাকের ওপর ও ত্বকে ব্যবহার করুন।',
                'net_weight' => '৫০ মিলি',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Antonio Victor Aqua Blue EDP',
                'category_id' => $category->id,
                'price' => 1250,
                'old_price' => 1600,
                'discount' => 22,
                'rating' => 4.4,
                'image' => 'perfume/antonio-victor-aqua-blue.jpg',
                'description' => 'ফ্রেশ এবং একুয়াটিক সুগন্ধি যা সতেজতা দেয়।',
                'ingredients' => 'সমুদ্রের নির্যাস ও সাইট্রাস',
                'usage' => 'দিনের বেলায় ব্যবহারের জন্য উপযুক্ত।',
                'net_weight' => '১০০ মিলি',
                'care' => 'শিশুদের নাগালের বাইরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nautica Blue Eau de Toilette',
                'category_id' => $category->id,
                'price' => 980,
                'old_price' => 1250,
                'discount' => 22,
                'rating' => 4.5,
                'image' => 'perfume/nautica-blue-edt.jpg',
                'description' => 'নৌকা এবং সমুদ্রের স্নিগ্ধ সুগন্ধি।',
                'ingredients' => 'জলজ নির্যাস ও কস্তুরী',
                'usage' => 'যেকোনো অনুষ্ঠানে ব্যবহার করুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'ব্যবহার শেষে ক্যাপ আটকে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Colour Me Pink Eau de Parfum',
                'category_id' => $category->id,
                'price' => 1450,
                'old_price' => 1800,
                'discount' => 19,
                'rating' => 4.6,
                'image' => 'perfume/colour-me-pink-edp.jpg',
                'description' => 'নারীদের জন্য মিষ্টি এবং ফুলের সুগন্ধি।',
                'ingredients' => 'গোলাপ ও ভ্যানিলা নির্যাস',
                'usage' => 'ঘাড় এবং কবজিতে স্প্রে করুন।',
                'net_weight' => '৫০ মিলি',
                'care' => 'আলো থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Victoria’s Secret Inspired Perfume',
                'category_id' => $category->id,
                'price' => 1650,
                'old_price' => 2100,
                'discount' => 21,
                'rating' => 4.5,
                'image' => 'perfume/victoria-secret-compatible.jpg',
                'description' => 'মনমুগ্ধকর এবং রোমান্টিক সুগন্ধি।',
                'ingredients' => 'ফল ও ফুলের মিশ্রণ',
                'usage' => 'পার্টি বা ডেটিংয়ের জন্য সেরা।',
                'net_weight' => '১০০ মিলি',
                'care' => 'শুষ্ক স্থানে সংরক্ষণ করুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'DAFT Signature Perfume',
                'category_id' => $category->id,
                'price' => 1350,
                'old_price' => 1700,
                'discount' => 21,
                'rating' => 4.4,
                'image' => 'perfume/daft-perfume.jpg',
                'description' => 'DAFT এর সিগনেচার স্টাইল এবং দারুণ ঘ্রাণ।',
                'ingredients' => 'মরিচ ও কাঠের নির্যাস',
                'usage' => 'দৈনিক ব্যবহারের উপযোগী।',
                'net_weight' => '১০০ মিলি',
                'care' => 'আগুন থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Villain Perfume for Men',
                'category_id' => $category->id,
                'price' => 1550,
                'old_price' => 1950,
                'discount' => 21,
                'rating' => 4.6,
                'image' => 'perfume/villain-perfume-men.jpg',
                'description' => 'পুরুষদের জন্য সাহসী এবং তীব্র সুগন্ধি।',
                'ingredients' => 'মস্ক ও মসলাদার নির্যাস',
                'usage' => 'কনফিডেন্ট লুকের জন্য স্প্রে করুন।',
                'net_weight' => '১০০ মিলি',
                'care' => 'শুষ্ক ও ঠান্ডা জায়গায় রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}