<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('name');
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2)->nullable();

            // NEW COLUMNS FOR SEEDERS
            $table->decimal('old_price', 10, 2)->nullable();
            $table->integer('discount')->default(0);
            $table->decimal('rating', 2, 1)->default(0);

            $table->boolean('is_trending')->default(0);

            // 🌟 প্রোডাক্ট ডিটেইলস রাখার জন্য কলামসমূহ
            $table->string('colour')->nullable();
            $table->string('fabric')->nullable();
            $table->string('value_addition')->nullable();
            $table->string('cut_fit')->nullable();
            
            // নতুন যোগ করা কলাম যা আপনার ড্রয়ারে দরকার
            $table->text('description')->nullable();
            $table->text('ingredients')->nullable();
            $table->text('usage')->nullable();
            $table->string('net_weight')->nullable();
            $table->text('care')->nullable();

            $table->timestamps();

            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};