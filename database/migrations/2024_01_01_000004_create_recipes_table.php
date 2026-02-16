<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image'); // gambar utama resep
            $table->text('description');
            $table->integer('cooking_time'); // dalam menit
            $table->integer('servings'); // untuk berapa orang
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
