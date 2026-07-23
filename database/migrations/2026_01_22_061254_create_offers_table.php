<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('discount')->default(0);
            $table->timestamps(); // 🔥 MUST
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};