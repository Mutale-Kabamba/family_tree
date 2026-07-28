<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'generation_level',
        'is_active',
        'is_super_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'generation_level' => 'integer',
            'is_active' => 'boolean',
            'is_super_admin' => 'boolean',
        ];
    }

    /**
     * Filament Panel Authorization.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }

    /**
     * Human-friendly generation role name.
     */
    public function getGenerationRoleNameAttribute(): string
    {
        if ($this->is_super_admin) {
            return 'Super Administrator';
        }

        return match ($this->generation_level) {
            1 => 'Grandparent (Root Ancestor)',
            2 => 'Parent / Aunt / Uncle',
            3 => 'Child / Cousin',
            4 => 'Great-Grandchild',
            default => 'Family Member',
        };
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function familyMember(): HasOne
    {
        return $this->hasOne(FamilyMember::class, 'user_id');
    }

    public function createdMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class, 'created_by_user_id');
    }

    public function isRoot(): bool
    {
        return $this->generation_level === 1;
    }

    public function canManageGeneration(int $targetGeneration): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return $this->generation_level < 4 && $targetGeneration === ($this->generation_level + 1);
    }
}
