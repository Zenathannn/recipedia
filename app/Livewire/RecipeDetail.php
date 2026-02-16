<?php

namespace App\Livewire;

use App\Models\Recipe;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class RecipeDetail extends Component
{
    public Recipe $recipe;

    public function mount($slug)
    {
        $this->recipe = Recipe::where('slug', $slug)
            ->with(['user', 'category', 'ingredients', 'tools', 'steps', 'tags', 'ratings.user'])
            ->firstOrFail();

        // Increment view count (hanya jika approved)
        if ($this->recipe->status === 'approved') {
            $this->recipe->incrementViews();
        }
    }

    public function render()
    {
        // Ambil resep terkait (same category, approved, not current)
        $relatedRecipes = Recipe::where('category_id', $this->recipe->category_id)
            ->where('id', '!=', $this->recipe->id)
            ->where('status', 'approved')
            ->take(4)
            ->get();

        return view('livewire.recipe-detail', [
            'relatedRecipes' => $relatedRecipes,
        ]);
    }
}
