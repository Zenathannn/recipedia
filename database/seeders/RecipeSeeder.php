<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeStep;
use App\Models\RecipeTool;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role_id', 2)->get(); // Ambil user biasa
        $categories = Category::all();
        $tags = Tag::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        // Resep 1: Nasi Goreng Spesial
        $recipe1 = Recipe::create([
            'user_id' => $users->random()->id,
            'category_id' => $categories->where('slug', 'makan-siang')->first()->id,
            'title' => 'Nasi Goreng Spesial',
            'slug' => 'nasi-goreng-spesial-' . time(),
            'image' => 'recipes/nasi-goreng.jpg',
            'description' => 'Nasi goreng lezat dengan bumbu rahasia keluarga. Cocok untuk sarapan atau makan malam.',
            'cooking_time' => 20,
            'servings' => 2,
            'difficulty' => 'easy',
            'status' => 'approved',
            'view_count' => 150,
        ]);

        // Ingredients untuk Nasi Goreng
        $ingredients1 = [
            ['ingredient_name' => 'Nasi Putih', 'amount' => 300, 'unit' => 'gram', 'order' => 0],
            ['ingredient_name' => 'Bawang Putih', 'amount' => 3, 'unit' => 'siung', 'order' => 1],
            ['ingredient_name' => 'Bawang Merah', 'amount' => 2, 'unit' => 'siung', 'order' => 2],
            ['ingredient_name' => 'Telur', 'amount' => 2, 'unit' => 'butir', 'order' => 3],
            ['ingredient_name' => 'Kecap Manis', 'amount' => 2, 'unit' => 'sendok makan', 'order' => 4],
            ['ingredient_name' => 'Garam', 'amount' => 0.5, 'unit' => 'sendok teh', 'order' => 5],
        ];

        foreach ($ingredients1 as $ing) {
            RecipeIngredient::create(array_merge(['recipe_id' => $recipe1->id], $ing));
        }

        // Tools untuk Nasi Goreng
        $tools1 = ['Wajan', 'Spatula', 'Pisau', 'Talenan'];
        foreach ($tools1 as $tool) {
            RecipeTool::create([
                'recipe_id' => $recipe1->id,
                'tool_name' => $tool
            ]);
        }

        // Steps untuk Nasi Goreng
        $steps1 = [
            ['step_number' => 1, 'description' => 'Panaskan minyak di wajan, tumis bawang putih dan bawang merah hingga harum.', 'image' => null],
            ['step_number' => 2, 'description' => 'Masukkan telur, orak-arik hingga matang.', 'image' => null],
            ['step_number' => 3, 'description' => 'Tambahkan nasi putih, aduk rata dengan bumbu.', 'image' => null],
            ['step_number' => 4, 'description' => 'Tuangkan kecap manis dan garam, aduk hingga merata.', 'image' => null],
            ['step_number' => 5, 'description' => 'Masak dengan api besar selama 3-5 menit sambil terus diaduk.', 'image' => null],
        ];

        foreach ($steps1 as $step) {
            RecipeStep::create(array_merge(['recipe_id' => $recipe1->id], $step));
        }

        // Attach tags
        $recipe1->tags()->attach($tags->whereIn('slug', ['pedas', 'gurih', 'cepat-saji'])->pluck('id'));

        // Resep 2: Smoothie Bowl (contoh kedua)
        $recipe2 = Recipe::create([
            'user_id' => $users->random()->id,
            'category_id' => $categories->where('slug', 'sarapan')->first()->id,
            'title' => 'Smoothie Bowl Buah Segar',
            'slug' => 'smoothie-bowl-buah-segar-' . time(),
            'image' => 'recipes/smoothie-bowl.jpg',
            'description' => 'Sarapan sehat dengan smoothie bowl yang kaya nutrisi dan warna-warni.',
            'cooking_time' => 10,
            'servings' => 1,
            'difficulty' => 'easy',
            'status' => 'approved',
            'view_count' => 89,
        ]);

        // Ingredients untuk Smoothie
        $ingredients2 = [
            ['ingredient_name' => 'Pisang Beku', 'amount' => 2, 'unit' => 'buah', 'order' => 0],
            ['ingredient_name' => 'Stroberi', 'amount' => 100, 'unit' => 'gram', 'order' => 1],
            ['ingredient_name' => 'Yogurt Plain', 'amount' => 100, 'unit' => 'gram', 'order' => 2],
            ['ingredient_name' => 'Granola', 'amount' => 30, 'unit' => 'gram', 'order' => 3],
            ['ingredient_name' => 'Madu', 'amount' => 1, 'unit' => 'sendok makan', 'order' => 4],
        ];

        foreach ($ingredients2 as $ing) {
            RecipeIngredient::create(array_merge(['recipe_id' => $recipe2->id], $ing));
        }

        // Tools untuk Smoothie
        $tools2 = ['Blender', 'Mangkuk', 'Sendok'];
        foreach ($tools2 as $tool) {
            RecipeTool::create([
                'recipe_id' => $recipe2->id,
                'tool_name' => $tool
            ]);
        }

        // Steps untuk Smoothie
        $steps2 = [
            ['step_number' => 1, 'description' => 'Masukkan pisang beku, stroberi, dan yogurt ke dalam blender.', 'image' => null],
            ['step_number' => 2, 'description' => 'Blender hingga halus dan creamy.', 'image' => null],
            ['step_number' => 3, 'description' => 'Tuangkan ke mangkuk, hias dengan granola dan madu.', 'image' => null],
        ];

        foreach ($steps2 as $step) {
            RecipeStep::create(array_merge(['recipe_id' => $recipe2->id], $step));
        }

        // Attach tags
        $recipe2->tags()->attach($tags->whereIn('slug', ['sehat', 'diet', 'vegetarian', 'manis'])->pluck('id'));
    }
}
