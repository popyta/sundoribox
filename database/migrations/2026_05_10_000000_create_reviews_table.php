<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // নিশ্চিত করুন যে টেবিলটি আগে নেই, থাকলে ডিলিট করে নতুন করে তৈরি হবে
        Schema::dropIfExists('reviews');

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Product Relation
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // User Relation: nullable করা হয়েছে যাতে গেস্ট ইউজারও রিভিউ দিতে পারে
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // নাম সংরক্ষণ করার জন্য কলাম
            $table->string('name')->nullable();

            // Rating (1-5)
            $table->integer('rating');

            // Review Comment
            $table->text('comment');

            // Review Images
            $table->json('review_images')->nullable();

            // Seller Response
            $table->text('seller_response')->nullable();

            // রিঅ্যাকশন বা হেল্পফুল কাউন্টের জন্য
            $table->integer('likes')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};