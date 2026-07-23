<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class FootCreamSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'foot-cream')->first();

        if (!$category) {
            throw new \Exception("Category 'foot-cream' not found. Run CategorySeeder first.");
        }

        // বিদ্যমান ডাটা মুছে নতুন করে সিড করা
        DB::table('products')->where('category_id', $category->id)->delete();

        DB::table('products')->insert([
            [
                'name' => 'Scholl Athlete’s Foot Cream',
                'category_id' => $category->id,
                'price' => 720,
                'old_price' => 900,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'foot-cream/scholl-athletes-foot.jpg',
                'description' => 'অ্যাথলেটস ফুট বা পায়ের আঙুলের ফাঁকে হওয়া ফাঙ্গাল ইনফেকশন দূর করতে কার্যকর ক্রিম।',
                'ingredients' => 'টারবিনাফিন হাইড্রোক্লোরাইড, ময়েশ্চারাইজিং বেস।',
                'usage' => 'পরিষ্কার ও শুকনো পায়ে আক্রান্ত স্থানে পাতলা করে দিনে একবার লাগান।',
                'net_weight' => '১৫ গ্রাম',
                'care' => 'ব্যবহারের পর হাত ভালো করে ধুয়ে ফেলুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Beauty Formulas Softening Foot Cream',
                'category_id' => $category->id,
                'price' => 520,
                'old_price' => 680,
                'discount' => 24,
                'rating' => 4.4,
                'image' => 'foot-cream/beauty-formulas-softening.jpg',
                'description' => 'পায়ের রুক্ষ ত্বক নরম ও মসৃণ করতে এই ইনটেনসিভ ফুট ক্রিমটি দারুণ।',
                'ingredients' => 'পেপারমিন্ট অয়েল, গ্লিসারিন, ইউরিয়া।',
                'usage' => 'প্রতি রাতে ঘুমানোর আগে পায়ে ম্যাসাজ করে লাগান।',
                'net_weight' => '১০০ মিলি',
                'care' => 'ঠান্ডা ও শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CeraVe SA Renewing Foot Cream',
                'category_id' => $category->id,
                'price' => 980,
                'old_price' => 1200,
                'discount' => 18,
                'rating' => 4.7,
                'image' => 'foot-cream/cerave-sa-renewing.jpg',
                'description' => 'পায়ের ফাটা ও শুষ্ক ত্বক সারাতে চর্মরোগ বিশেষজ্ঞদের অনুমোদিত একটি প্রিমিয়াম ক্রিম।',
                'ingredients' => 'স্যালিসাইলিক অ্যাসিড, সিরামাইডস, অ্যামোনিয়াম ল্যাকটেট।',
                'usage' => 'প্রয়োজন অনুযায়ী পায়ে মালিশ করুন।',
                'net_weight' => '৮৮ মিলি',
                'care' => 'সরাসরি সূর্যালোক থেকে দূরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hansaplast Dry Feet Cream',
                'category_id' => $category->id,
                'price' => 680,
                'old_price' => 850,
                'discount' => 20,
                'rating' => 4.5,
                'image' => 'foot-cream/hansaplast-dry-feet.jpg',
                'description' => 'খুবই শুষ্ক পায়ের ত্বককে তাৎক্ষণিক হাইড্রেটেড ও সতেজ করতে কার্যকর।',
                'ingredients' => '১০% ইউরিয়া, ময়েশ্চারাইজিং লিপিড।',
                'usage' => 'পায়ের শুকনো অংশে ভালো করে ঘষে লাগিয়ে নিন।',
                'net_weight' => '৭৫ মিলি',
                'care' => 'শিশুদের নাগালের বাইরে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fixderma Repair & Restore Foot Cream',
                'category_id' => $category->id,
                'price' => 560,
                'old_price' => 720,
                'discount' => 22,
                'rating' => 4.4,
                'image' => 'foot-cream/fixderma-repair.jpg',
                'description' => 'গোড়ালি ফাটা রোধ করতে এবং পায়ের ত্বক পুনরায় গঠন করতে সাহায্য করে।',
                'ingredients' => 'শিয়া বাটার, ল্যাকটিক অ্যাসিড, ভিটামিন ই।',
                'usage' => 'গোড়ালির ফাটা অংশে বেশি মনোযোগ দিয়ে লাগান।',
                'net_weight' => '৫০ গ্রাম',
                'care' => 'শুষ্ক স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Miracle Foot Care Repair Cream',
                'category_id' => $category->id,
                'price' => 650,
                'old_price' => 820,
                'discount' => 21,
                'rating' => 4.5,
                'image' => 'foot-cream/miracle-foot-care.jpg',
                'description' => 'পায়ের ত্বককে দ্রুত হিলিং বা সারিয়ে তুলতে একটি মিরাকেল সমাধান।',
                'ingredients' => 'প্রাকৃতিক নির্যাস, মিনারেল অয়েল, অ্যালোভেরা।',
                'usage' => 'প্রতিদিন দুইবার পায়ে ম্যাসাজ করুন।',
                'net_weight' => '৬০ গ্রাম',
                'care' => 'ব্যবহারের পর ঢাকনা আটকে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Star Feet & Heel Repair Cream',
                'category_id' => $category->id,
                'price' => 480,
                'old_price' => 620,
                'discount' => 23,
                'rating' => 4.2,
                'image' => 'foot-cream/star-feet-heel-50g.jpg',
                'description' => 'গোড়ালি ফাটা দূর করার জন্য সাশ্রয়ী ও কার্যকর একটি সমাধান।',
                'ingredients' => 'ভেসলিন বেস, গ্লিসারিন, প্রাকৃতিক সুগন্ধি।',
                'usage' => 'রাতে ঘুমানোর আগে পায়ে লাগিয়ে মোজা পরে নিন।',
                'net_weight' => '৫০ গ্রাম',
                'care' => 'ঠান্ডা স্থানে রাখুন।',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}