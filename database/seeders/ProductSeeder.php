<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Lipstick Red',
                'category_id' => 1, // Lip Makeup
                'price' => 12.99,
                'image' => 'lipstick_red.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Eyeliner Black',
                'category_id' => 2, // Eye Makeup
                'price' => 8.50,
                'image' => 'eyeliner_black.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Face Powder',
                'category_id' => 3, // Face Makeup
                'price' => 10.25,
                'image' => 'face_powder.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blush Pink',
                'category_id' => 4, // Blush & Highlighter
                'price' => 7.75,
                'image' => 'blush_pink.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Makeup Remover Gel',
                'category_id' => 5, // Makeup Remover
                'price' => 5.50,
                'image' => 'makeup_remover_gel.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}