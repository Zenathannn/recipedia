<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug'
    ];

    /**
     * Relasi: Tag belongs to many Recipes
     */
    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'recipe_tags');
    }

    /**
     * Scope popular tags
     */
    public function scopePopular($query, $limit = 10)
    {
        return $query->withCount('recipes')
            ->orderBy('recipes_count', 'desc')
            ->limit($limit);
    }
}
