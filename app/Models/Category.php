<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description'
    ];

    /**
     * Relasi: Category memiliki banyak resep
     */
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    /**
     * Get icon URL atau default
     */
    public function iconUrl(): string
    {
        return $this->icon ?? 'utensils';
    }

    /**
     * Scope untuk query aktif
     */
    public function scopeWithRecipeCount($query)
    {
        return $query->withCount(['recipes' => function ($q) {
            $q->where('status', 'approved');
        }]);
    }
}
