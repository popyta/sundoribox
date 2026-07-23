<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        // Face Makeup
        $faceCategory = Category::where('slug', 'face-makeup')->first();
        if ($faceCategory) {
            Product::where('name', 'LIKE', '%Face%')->update(['category_id' => $faceCategory->id]);
        }

        // Blush & Highlighter
        $blushCategory = Category::where('slug', 'blush-and-highlighter')->first();
        if ($blushCategory) {
            Product::where('name', 'LIKE', '%Blush%')->update(['category_id' => $blushCategory->id]);
        }

        // Eye Makeup
        $eyeCategory = Category::where('slug', 'eye-makeup')->first();
        if ($eyeCategory) {
            Product::where('name', 'LIKE', '%Eye%')->update(['category_id' => $eyeCategory->id]);
        }

        // Lip Makeup
        $lipCategory = Category::where('slug', 'lip-makeup')->first();
        if ($lipCategory) {
            Product::where('name', 'LIKE', '%Lip%')->update(['category_id' => $lipCategory->id]);
        }

        // Makeup Removers
        $removerCategory = Category::where('slug', 'makeup-remover')->first();
        if ($removerCategory) {
            Product::where('name', 'LIKE', '%Remover%')->update(['category_id' => $removerCategory->id]);
        }
    }
}