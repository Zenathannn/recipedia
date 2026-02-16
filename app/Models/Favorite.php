<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipe_id'
    ];

    /**
     * Relasi: Favorite belongs to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Favorite belongs to Recipe
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /**
     * Scope: Favorit dari user tertentu
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Toggle favorite (static method)
     */
    public static function toggle(User $user, Recipe $recipe): bool
    {
        $favorite = self::where('user_id', $user->id)
            ->where('recipe_id', $recipe->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return false; // Unfavorited
        } else {
            self::create([
                'user_id' => $user->id,
                'recipe_id' => $recipe->id
            ]);
            return true; // Favorited
        }
    }
}
