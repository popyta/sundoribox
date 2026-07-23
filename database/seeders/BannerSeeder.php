<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner; // ✅ Model import করা লাগবে

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'title' => 'Glow Your Beauty',
            'subtitle' => 'Best Beauty Products in One Place',
            'image' => 'banner1.jpg',
            'link' => '#'
        ]);

        Banner::create([
            'title' => 'Special Offer',
            'subtitle' => 'Discounts up to 50%',
            'image' => 'banner2.jpg',
            'link' => '#'
        ]);
    }
}