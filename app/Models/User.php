<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'avatar',
        'bio',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Relasi: User belongs to Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relasi: User memiliki banyak resep
     */
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    /**
     * Relasi: User memiliki banyak favorit
     */
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Relasi: User memiliki banyak rating
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Relasi: User memiliki banyak contact messages
     */
    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class);
    }

    // ============================================
    // HELPER METHODS (YANG PENTING!)
    // ============================================

    /**
     * Cek apakah user adalah admin
     * 
     * @return bool
     */
    public function isAdmin(): bool
    {
        // Cek jika role ada dan slug = 'admin'
        return $this->role && $this->role->slug === 'admin';
    }

    /**
     * Cek apakah user adalah user biasa
     * 
     * @return bool
     */
    public function isUser(): bool
    {
        return $this->role && $this->role->slug === 'user';
    }

    /**
     * Get avatar URL
     * 
     * @return string
     */
    public function avatarUrl(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        // Generate avatar dari nama
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=f97316&color=fff&size=128';
    }

    /**
     * Cek apakah user sudah favorit resep tertentu
     * 
     * @param Recipe $recipe
     * @return bool
     */
    public function hasFavorited(Recipe $recipe): bool
    {
        return $this->favorites()->where('recipe_id', $recipe->id)->exists();
    }

    /**
     * Cek apakah user sudah rating resep tertentu
     * 
     * @param Recipe $recipe
     * @return bool
     */
    public function hasRated(Recipe $recipe): bool
    {
        return $this->ratings()->where('recipe_id', $recipe->id)->exists();
    }

    /**
     * Get user role name
     * 
     * @return string
     */
    public function roleName(): string
    {
        return $this->role?->name ?? 'Unknown';
    }
}
