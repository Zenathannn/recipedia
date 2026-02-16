<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained('recipes')->onDelete('cascade');
            $table->string('image_path'); // path gambar tambahan
            $table->boolean('is_primary')->default(false); // gambar utama di galeri?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_images');
    }
};
