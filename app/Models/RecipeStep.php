<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeStep extends Model
{
    use HasFactory;

    protected $table = 'recipe_steps';

    protected $fillable = [
        'recipe_id',
        'step_number',
        'description',
        'image'
    ];

    protected $casts = [
        'step_number' => 'integer'
    ];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function imageUrl(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    public function stepLabel(): string
    {
        return 'Langkah ' . $this->step_number;
    }
}
