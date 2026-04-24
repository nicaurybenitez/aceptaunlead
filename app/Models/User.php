<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'dni',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'status' => UserStatus::class,
    ];

    public function roleEntries(): HasMany
    {
        return $this->hasMany(UserRoleEntry::class);
    }

    public function hasRole(UserRole $role): bool
    {
        return $this->roleEntries->contains('role', $role);
    }

    public function hasAnyRole(array $roles): bool
    {
        $userRoles = $this->roleEntries->pluck('role');
        foreach ($roles as $role) {
            $r = $role instanceof UserRole ? $role : UserRole::from($role);
            if ($userRoles->contains($r)) return true;
        }
        return false;
    }

    public function syncRoles(array $roles): void
    {
        $this->roleEntries()->delete();
        foreach ($roles as $role) {
            $this->roleEntries()->create([
                'role' => $role instanceof UserRole ? $role->value : $role,
            ]);
        }
        $this->unsetRelation('roleEntries');
    }

    /**
     * Backward-compat accessor: returns the highest-priority role.
     * Admin > Senior > Junior
     */
    public function getRoleAttribute(): UserRole
    {
        $roles = $this->roleEntries->pluck('role');
        if ($roles->contains(UserRole::ADMIN)) return UserRole::ADMIN;
        if ($roles->contains(UserRole::SENIOR)) return UserRole::SENIOR;
        return UserRole::JUNIOR;
    }

    public function createdLeads(): HasMany
    {
        return $this->hasMany(Lead::class, 'junior_id');
    }

    public function managedLeads(): HasMany
    {
        return $this->hasMany(Lead::class, 'senior_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class, 'author_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(LeadEvent::class, 'actor_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    public function isJunior(): bool
    {
        return $this->hasRole(UserRole::JUNIOR);
    }

    public function isSenior(): bool
    {
        return $this->hasRole(UserRole::SENIOR);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::ADMIN);
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::ACTIVE;
    }
}
