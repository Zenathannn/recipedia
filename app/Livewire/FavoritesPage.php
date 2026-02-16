<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class FavoritesPage extends Component
{
    public function render()
    {
        // Ambil resep yang difavoritkan user
        $favoriteRecipes = Auth::user()->favorites()
            ->with(['recipe.category', 'recipe.user'])
            ->latest()
            ->paginate(12);

        return view('livewire.favorites-page', [
            'favorites' => $favoriteRecipes,
        ]);
    }
}
