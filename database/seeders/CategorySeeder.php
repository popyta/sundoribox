<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // ক্যাটাগরিগুলোর চাইল্ড-প্যারেন্ট স্ট্রাকচার ডাটা এরি
        $nestedCategories = [
            
            // ১. Makeup Group
            'Makeup' => [
                ['name' => 'Lip Makeup', 'slug' => 'lip-makeup'],
                ['name' => 'Eye Makeup', 'slug' => 'eye-makeup'],
                ['name' => 'Face Makeup', 'slug' => 'face-makeup'],
                ['name' => 'Blush & Highlighter', 'slug' => 'blush-and-highlighter'],
                ['name' => 'Makeup Remover', 'slug' => 'makeup-remover'],
                ['name' => 'Makeup Brushes', 'slug' => 'makeup-brushes'],
                ['name' => 'Beauty Blender', 'slug' => 'beauty-blender'],
            ],

            // ২. Skincare Group
            'Skincare' => [
                ['name' => 'Face Wash', 'slug' => 'face-wash'],
                ['name' => 'Moisturizer', 'slug' => 'moisturizer'],
                ['name' => 'Sunscreen', 'slug' => 'sunscreen'],
                ['name' => 'Serum', 'slug' => 'serum'],
                ['name' => 'Face Mask', 'slug' => 'face-mask'],
                ['name' => 'Night Cream', 'slug' => 'night-cream'],
                ['name' => 'Toner', 'slug' => 'toner'],
            ],

            // ৩. Hair Care Group
            'Hair Care' => [
                ['name' => 'Shampoo', 'slug' => 'shampoo'],
                ['name' => 'Conditioner', 'slug' => 'conditioner'],
                ['name' => 'Hair Oil', 'slug' => 'hair-oil'],
                ['name' => 'Hair Mask', 'slug' => 'hair-mask'],
                ['name' => 'Hair Serum', 'slug' => 'hair-serum'],
                ['name' => 'Hair Color', 'slug' => 'hair-color'],
                ['name' => 'Hair Styling', 'slug' => 'hair-styling'],
                ['name' => 'Hair Accessories', 'slug' => 'hair-accessories'],
            ],

            // ৪. Body Care Group
            'Body Care' => [
                ['name' => 'Body Lotion', 'slug' => 'body-lotion'],
                ['name' => 'Deodorant', 'slug' => 'deodorant'],
                ['name' => 'Body Wash', 'slug' => 'body-wash'],
                ['name' => 'Hand Cream', 'slug' => 'hand-cream'],
                ['name' => 'Foot Cream', 'slug' => 'foot-cream'],
                ['name' => 'Oral Care', 'slug' => 'oral-care'],
                ['name' => 'Body Scrub', 'slug' => 'body-scrub'],
                ['name' => 'Shower Gel', 'slug' => 'shower-gel'],
                ['name' => 'Hand Wash', 'slug' => 'hand-wash'],
                ['name' => 'Bath Bombs', 'slug' => 'bath-bombs'],
            ],

            // ৫. Fragrance Group
            'Fragrance' => [
                ['name' => 'Perfume', 'slug' => 'perfume'],
                ['name' => 'Body Mist', 'slug' => 'body-mist'],
                ['name' => 'Deodorant Spray', 'slug' => 'deodorant-spray'],
                ['name' => 'Cologne', 'slug' => 'cologne'],
            ],

            // ৬. Nail Care Group
            'Nail Care' => [
                ['name' => 'Nail Polish', 'slug' => 'nail-polish'],
                ['name' => 'Nail Remover', 'slug' => 'nail-remover'],
                ['name' => 'Nail Tools', 'slug' => 'nail-tools'],
                ['name' => 'Nail Art Accessories', 'slug' => 'nail-art-accessories'],
            ],

            // ৭. Beauty Appliances Group
            'Beauty Appliances' => [
                ['name' => 'Hair Dryer', 'slug' => 'hair-dryer'],
                ['name' => 'Hair Straightener', 'slug' => 'straightener'],
                ['name' => 'Curling Iron', 'slug' => 'curling-iron'],
            ],

            // ৮. Combos & Kits Group
            'Combos & Kits' => [
                ['name' => 'Makeup Kits', 'slug' => 'makeup-kits'],
                ['name' => 'Skincare Combos', 'slug' => 'skincare-combos'],
                ['name' => 'Haircare Combos', 'slug' => 'haircare-combos'],
                ['name' => 'Personal Care Combos', 'slug' => 'personal-care-combos'],
            ],

            // ৯. Home Fragrance Group
            'Home Fragrance' => [
                ['name' => 'Scented Candles', 'slug' => 'scented-candles'],
                ['name' => 'Diffusers', 'slug' => 'diffusers'],
                ['name' => 'Air Fresheners', 'slug' => 'air-fresheners'],
            ],

            // ১০. Baby Care Group
            'Baby Care' => [
                ['name' => 'Baby Lotion', 'slug' => 'baby-lotion'],
                ['name' => 'Baby Powder', 'slug' => 'baby-powder'],
                ['name' => 'Baby Shampoo', 'slug' => 'baby-shampoo'],
                ['name' => 'Diaper Cream', 'slug' => 'diaper-cream'],
            ],

            // ১১. Soaps & Sanitizers Group
            'Soaps & Sanitizers' => [
                ['name' => 'Hand Soap', 'slug' => 'hand-soap'],
                ['name' => 'Bath Soap', 'slug' => 'bath-soap'],
                ['name' => 'Sanitizer', 'slug' => 'sanitizer'],
                ['name' => 'Liquid Soap', 'slug' => 'liquid-soap'],
            ],

            // ১২. Bags & Travel Kits Group
            'Bags & Travel' => [
                ['name' => 'Makeup Bags', 'slug' => 'makeup-bags'],
                ['name' => 'Travel Kits', 'slug' => 'travel-kits'],
                ['name' => 'Travel Size Skincare', 'slug' => 'travel-size-skincare'],
                ['name' => 'Travel Makeup', 'slug' => 'travel-makeup'],
                ['name' => 'Toiletry Kits', 'slug' => 'toiletry-kits'],
            ],

            // ১৩. Health & Wellness Group
            'Health & Wellness' => [
                ['name' => 'Vitamins', 'slug' => 'vitamins'],
                ['name' => 'Supplements', 'slug' => 'supplements'],
                ['name' => 'Essential Oils', 'slug' => 'essential-oils'],
            ],
        ];

        // লুপ চালিয়ে ডাটাবেজে রিলেশনসহ ইনসার্ট করা
        foreach ($nestedCategories as $parentName => $subCategories) {
            
            // প্রথমে মেইন (Parent) ক্যাটাগরি তৈরি বা আপডেট করা
            $parentCategory = Category::updateOrCreate(
                ['slug' => Str::slug($parentName)],
                [
                    'name' => $parentName,
                    'parent_id' => null // মেইন ক্যাটাগরির প্যারেন্ট সব সময় null হয়
                ]
            );

            // এবার ঐ মেইন ক্যাটাগরির আন্ডারে সাব-ক্যাটাগরিগুলো সেভ করা
            foreach ($subCategories as $sub) {
                Category::updateOrCreate(
                    ['slug' => $sub['slug']],
                    [
                        'name' => $sub['name'],
                        'parent_id' => $parentCategory->id // এখানে প্যারেন্ট আইডি কানেক্ট হচ্ছে
                    ]
                );
            }
        }
    }
}