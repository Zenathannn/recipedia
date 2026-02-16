<?php

namespace App\Livewire\Admin;

use App\Models\Recipe;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class RecipeApproval extends Component
{
    use WithPagination;

    public $statusFilter = 'pending';
    public $search = '';
    public $selectedRecipe = null;
    public $showModal = false;
    public $rejectionReason = '';

    public function approve($recipeId)
    {
        $recipe = Recipe::findOrFail($recipeId);
        $recipe->update(['status' => 'approved']);

        session()->flash('success', 'Resep "' . $recipe->title . '" telah disetujui!');
    }

    public function reject($recipeId)
    {
        $this->validate(['rejectionReason' => 'required|min:10']);

        $recipe = Recipe::findOrFail($recipeId);
        $recipe->update([
            'status' => 'rejected',
            // Bisa tambahkan field rejection_reason jika ada di database
        ]);

        $this->showModal = false;
        $this->rejectionReason = '';
        $this->selectedRecipe = null;

        session()->flash('success', 'Resep "' . $recipe->title . '" telah ditolak!');
    }

    public function openRejectModal($recipeId)
    {
        $this->selectedRecipe = $recipeId;
        $this->showModal = true;
    }

    public function deleteRecipe($recipeId)
    {
        $recipe = Recipe::findOrFail($recipeId);

        // Hapus gambar
        if ($recipe->image) {
            \Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();
        session()->flash('success', 'Resep berhasil dihapus!');
    }

    public function render()
    {
        $recipes = Recipe::when($this->statusFilter !== 'all', function ($query) {
            $query->where('status', $this->statusFilter);
        })
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->with(['user', 'category'])
            ->latest()
            ->paginate(10);

        $stats = [
            'all' => Recipe::count(),
            'pending' => Recipe::where('status', 'pending')->count(),
            'approved' => Recipe::where('status', 'approved')->count(),
            'rejected' => Recipe::where('status', 'rejected')->count(),
        ];

        return view('livewire.admin.recipe-approval', [
            'recipes' => $recipes,
            'stats' => $stats,
        ]);
    }
}
