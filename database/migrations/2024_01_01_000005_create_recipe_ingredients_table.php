<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained('recipes')->onDelete('cascade');
            $table->string('ingredient_name'); // nama bahan: "Ayam", "Bawang Putih"
            $table->decimal('amount', 8, 2); // jumlah: 500, 2.5
            $table->string('unit'); // satuan: gram, kg, sendok, pcs, ml
            $table->integer('order')->default(0); // urutan bahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
