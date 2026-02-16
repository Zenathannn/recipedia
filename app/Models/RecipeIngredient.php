<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeIngredient extends Model
{
    use HasFactory;

    protected $table = 'recipe_ingredients';

    protected $fillable = [
        'recipe_id',
        'ingredient_name',
        'amount',
        'unit',
        'order'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'order' => 'integer'
    ];

    /**
     * Relasi: Ingredient belongs to Recipe
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /**
     * Get formatted amount (misal: "500 gram", "2 sendok makan")
     */
    public function formatted(): string
    {
        // Hilangkan .00 jika bilangan bulat
        $amount = $this->amount == intval($this->amount)
            ? intval($this->amount)
            : $this->amount;

        return $amount . ' ' . $this->unit . ' ' . $this->ingredient_name;
    }
}
