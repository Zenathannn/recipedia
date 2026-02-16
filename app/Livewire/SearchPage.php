<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\Tag;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Component;

#[Layout('components.layouts.app')]
class SearchPage extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategory = '';
    public $selectedDifficulty = '';
    public $selectedTags = [];
    public $sortBy = 'latest';

    protected $queryString = ['search', 'selectedCategory', 'selectedDifficulty', 'sortBy'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function toggleTag($tagId)
    {
        if (in_array($tagId, $this->selectedTags)) {
            $this->selectedTags = array_diff($this->selectedTags, [$tagId]);
        } else {
            $this->selectedTags[] = $tagId;
        }
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'selectedCategory', 'selectedDifficulty', 'selectedTags', 'sortBy']);
        $this->resetPage();
    }

    public function render()
    {
        $recipes = Recipe::where('status', 'approved')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedCategory, function ($query) {
                $query->whereHas('category', fn($q) => $q->where('slug', $this->selectedCategory));
            })
            ->when($this->selectedDifficulty, function ($query) {
                $query->where('difficulty', $this->selectedDifficulty);
            })
            ->when($this->selectedTags, function ($query) {
                $query->whereHas('tags', fn($q) => $q->whereIn('id', $this->selectedTags));
            })
            ->when($this->sortBy === 'latest', fn($q) => $q->latest())
            ->when($this->sortBy === 'popular', fn($q) => $q->orderBy('view_count', 'desc'))
            ->when($this->sortBy === 'rating', fn($q) => $q->withAvg('ratings', 'rating')->orderBy('ratings_avg_rating', 'desc'))
            ->with(['category', 'user'])
            ->paginate(12);

        return view('livewire.search-page', [
            'recipes' => $recipes,
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }
}
