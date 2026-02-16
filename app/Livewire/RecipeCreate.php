<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class RecipeCreate extends Component
{
    use WithFileUploads;

    // Edit mode
    public $recipeId = null;
    public $isEdit = false;

    public $currentStep = 1;
    public $totalSteps = 4;

    // Step 1: Basic Info
    #[Validate('required|min:5|max:200')]
    public $title = '';

    #[Validate('required|exists:categories,id')]
    public $category_id = '';

    #[Validate('required|min:20|max:2000')]
    public $description = '';

    public $image; // nullable untuk edit
    public $existingImage = null; // untuk edit mode

    #[Validate('required|integer|min:1|max:1440')]
    public $cooking_time = '';

    #[Validate('required|integer|min:1|max:50')]
    public $servings = '';

    #[Validate('required|in:easy,medium,hard')]
    public $difficulty = 'medium';

    // Step 2: Ingredients
    public $ingredients = [
        ['name' => '', 'amount' => '', 'unit' => '']
    ];

    // Step 3: Tools & Steps
    public $tools = [['name' => '']];
    public $steps = [
        ['description' => '', 'image' => null, 'existingImage' => null]
    ];

    // Step 4: Tags
    public $selectedTags = [];
    public $searchTag = '';

    public function mount($slug = null)
    {
        // Jika ada slug, berarti edit mode
        if ($slug) {
            $recipe = Recipe::where('slug', $slug)
                ->where('user_id', Auth::id())
                ->with(['ingredients', 'tools', 'steps', 'tags'])
                ->firstOrFail();

            $this->isEdit = true;
            $this->recipeId = $recipe->id;

            // Load data
            $this->title = $recipe->title;
            $this->category_id = $recipe->category_id;
            $this->description = $recipe->description;
            $this->existingImage = $recipe->image;
            $this->cooking_time = $recipe->cooking_time;
            $this->servings = $recipe->servings;
            $this->difficulty = $recipe->difficulty;

            // Load ingredients
            $this->ingredients = $recipe->ingredients->map(function ($ing) {
                return [
                    'name' => $ing->ingredient_name,
                    'amount' => $ing->amount,
                    'unit' => $ing->unit,
                ];
            })->toArray();

            // Load tools
            $this->tools = $recipe->tools->map(function ($tool) {
                return ['name' => $tool->tool_name];
            })->toArray();
            if (empty($this->tools)) {
                $this->tools = [['name' => '']];
            }

            // Load steps
            $this->steps = $recipe->steps->map(function ($step) {
                return [
                    'description' => $step->description,
                    'image' => null,
                    'existingImage' => $step->image,
                ];
            })->toArray();

            // Load tags
            $this->selectedTags = $recipe->tags->pluck('id')->toArray();
        }
    }

    // Add/Remove dynamic fields
    public function addIngredient()
    {
        $this->ingredients[] = ['name' => '', 'amount' => '', 'unit' => ''];
    }

    public function removeIngredient($index)
    {
        if (count($this->ingredients) > 1) {
            unset($this->ingredients[$index]);
            $this->ingredients = array_values($this->ingredients);
        }
    }

    public function addTool()
    {
        $this->tools[] = ['name' => ''];
    }

    public function removeTool($index)
    {
        if (count($this->tools) > 1) {
            unset($this->tools[$index]);
            $this->tools = array_values($this->tools);
        }
    }

    public function addStep()
    {
        $this->steps[] = ['description' => '', 'image' => null, 'existingImage' => null];
    }

    public function removeStep($index)
    {
        if (count($this->steps) > 1) {
            unset($this->steps[$index]);
            $this->steps = array_values($this->steps);
        }
    }

    // Step navigation
    public function nextStep()
    {
        // Validasi berdasarkan step saat ini
        if ($this->currentStep === 1) {
            $rules = [
                'title' => 'required|min:5|max:200',
                'category_id' => 'required|exists:categories,id',
                'description' => 'required|min:20|max:2000',
                'cooking_time' => 'required|integer|min:1|max:1440',
                'servings' => 'required|integer|min:1|max:50',
                'difficulty' => 'required|in:easy,medium,hard',
            ];

            // Image required hanya untuk create, nullable untuk edit
            if (!$this->isEdit) {
                $rules['image'] = 'required|image|max:5120';
            } else {
                $rules['image'] = 'nullable|image|max:5120';
            }

            $this->validate($rules);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'ingredients' => 'required|array|min:1',
                'ingredients.*.name' => 'required|string|min:2',
                'ingredients.*.amount' => 'required|numeric|min:0.1',
                'ingredients.*.unit' => 'required|string|min:1',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'steps' => 'required|array|min:1',
                'steps.*.description' => 'required|string|min:10',
                'steps.*.image' => 'nullable|image|max:2048',
            ]);
        }

        $this->currentStep++;
    }

    public function previousStep()
    {
        $this->currentStep--;
    }

    public function goToStep($step)
    {
        if ($step < $this->currentStep) {
            $this->currentStep = $step;
        }
    }

    // Toggle tag selection
    public function toggleTag($tagId)
    {
        if (in_array($tagId, $this->selectedTags)) {
            $this->selectedTags = array_diff($this->selectedTags, [$tagId]);
        } else {
            $this->selectedTags[] = $tagId;
        }
    }

    // Final submit
    public function save()
    {
        // Validasi semua data
        $rules = [
            'title' => 'required|min:5|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|min:20|max:2000',
            'cooking_time' => 'required|integer|min:1|max:1440',
            'servings' => 'required|integer|min:1|max:50',
            'difficulty' => 'required|in:easy,medium,hard',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.name' => 'required|string|min:2',
            'ingredients.*.amount' => 'required|numeric|min:0.1',
            'ingredients.*.unit' => 'required|string|min:1',
            'steps' => 'required|array|min:1',
            'steps.*.description' => 'required|string|min:10',
        ];

        // Image validation
        if (!$this->isEdit) {
            $rules['image'] = 'required|image|max:5120';
        } else {
            $rules['image'] = 'nullable|image|max:5120';
        }

        $this->validate($rules);

        // Handle image upload
        if ($this->image) {
            $imagePath = $this->image->store('recipes', 'public');
            // Hapus image lama jika edit
            if ($this->isEdit && $this->existingImage) {
                \Storage::disk('public')->delete($this->existingImage);
            }
        } else {
            $imagePath = $this->existingImage;
        }

        if ($this->isEdit) {
            // UPDATE mode
            $recipe = Recipe::findOrFail($this->recipeId);

            // Cek ownership
            if ($recipe->user_id !== Auth::id()) {
                abort(403);
            }

            $recipe->update([
                'category_id' => $this->category_id,
                'title' => $this->title,
                'image' => $imagePath,
                'description' => $this->description,
                'cooking_time' => $this->cooking_time,
                'servings' => $this->servings,
                'difficulty' => $this->difficulty,
                'status' => 'pending', // Kembali ke pending untuk di-review ulang
            ]);

            // Hapus data lama
            $recipe->ingredients()->delete();
            $recipe->tools()->delete();
            $recipe->steps()->delete();
            $recipe->tags()->detach();

            $message = 'Resep berhasil diperbarui! Menunggu persetujuan ulang.';
            $redirectRoute = 'my-recipes';
        } else {
            // CREATE mode
            $recipe = Recipe::create([
                'user_id' => Auth::id(),
                'category_id' => $this->category_id,
                'title' => $this->title,
                'slug' => Str::slug($this->title) . '-' . uniqid(),
                'image' => $imagePath,
                'description' => $this->description,
                'cooking_time' => $this->cooking_time,
                'servings' => $this->servings,
                'difficulty' => $this->difficulty,
                'status' => 'pending',
                'view_count' => 0,
            ]);

            $message = 'Resep berhasil diupload! Menunggu persetujuan admin.';
            $redirectRoute = 'my-recipes';
        }

        // Save ingredients
        foreach ($this->ingredients as $index => $ing) {
            if (!empty($ing['name'])) {
                $recipe->ingredients()->create([
                    'ingredient_name' => $ing['name'],
                    'amount' => $ing['amount'],
                    'unit' => $ing['unit'],
                    'order' => $index,
                ]);
            }
        }

        // Save tools
        foreach ($this->tools as $tool) {
            if (!empty($tool['name'])) {
                $recipe->tools()->create(['tool_name' => $tool['name']]);
            }
        }

        // Save steps with images
        foreach ($this->steps as $index => $step) {
            $stepImage = $step['existingImage'] ?? null;

            if (isset($step['image']) && $step['image']) {
                $stepImage = $step['image']->store('recipe-steps', 'public');
            }

            $recipe->steps()->create([
                'step_number' => $index + 1,
                'description' => $step['description'],
                'image' => $stepImage,
            ]);
        }

        // Attach tags
        if (!empty($this->selectedTags)) {
            $recipe->tags()->attach($this->selectedTags);
        }

        session()->flash('success', $message);
        return redirect()->route($redirectRoute);
    }

    public function render()
    {
        return view('livewire.recipe-create', [
            'categories' => Category::all(),
            'tags' => Tag::when($this->searchTag, function ($query) {
                $query->where('name', 'like', '%' . $this->searchTag . '%');
            })->get(),
            'isEdit' => $this->isEdit,
        ]);
    }
}
