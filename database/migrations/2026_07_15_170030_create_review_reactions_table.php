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
        Schema::create('review_reactions', function (Blueprint $table) {
            $table->id();
            // রিভিউ এর সাথে রিলেশন
            $table->foreignId('review_id')->constrained('reviews')->onDelete('cascade');
            // ইউজার এর সাথে রিলেশন
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // রিঅ্যাকশনের ধরন (like, love, sad, angry)
            $table->string('type'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_reactions');
    }
};