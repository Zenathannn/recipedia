<?php

namespace App\Livewire;

use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class MyRecipes extends Component
{
    use WithPagination;

    public $activeTab = 'all'; // all, pending, approved, rejected

    public function deleteRecipe($recipeId)
    {
        $recipe = Recipe::where('id', $recipeId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Hapus gambar
        if ($recipe->image) {
            \Storage::disk('public')->delete($recipe->image);
        }

        // Hapus resep (cascade akan hapus ingredients, tools, steps)
        $recipe->delete();

        session()->flash('success', 'Resep berhasil dihapus!');
    }

    public function render()
    {
        $query = Recipe::where('user_id', Auth::id())
            ->with(['category'])
            ->latest();

        // Filter berdasarkan tab
        if ($this->activeTab !== 'all') {
            $query->where('status', $this->activeTab);
        }

        $recipes = $query->paginate(10);

        // Statistik
        $stats = [
            'total' => Recipe::where('user_id', Auth::id())->count(),
            'pending' => Recipe::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'approved' => Recipe::where('user_id', Auth::id())->where('status', 'approved')->count(),
            'rejected' => Recipe::where('user_id', Auth::id())->where('status', 'rejected')->count(),
        ];

        return view('livewire.my-recipes', [
            'recipes' => $recipes,
            'stats' => $stats,
        ]);
    }
}
