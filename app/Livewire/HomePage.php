<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Recipe;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page', [
            'categories' => Category::withCount(['recipes' => function ($query) {
                $query->where('status', 'approved');
            }])->get(),

            'featuredRecipes' => Recipe::where('status', 'approved')
                ->with(['user', 'category'])
                ->latest()
                ->take(8)
                ->get(),

            'popularRecipes' => Recipe::where('status', 'approved')
                ->orderBy('view_count', 'desc')
                ->take(4)
                ->get(),
        ])->layout('layouts.app');
    }
}
