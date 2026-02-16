<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeTool extends Model
{
    use HasFactory;

    protected $table = 'recipe_tools';

    protected $fillable = [
        'recipe_id',
        'tool_name'
    ];

    /**
     * Relasi: Tool belongs to Recipe
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
