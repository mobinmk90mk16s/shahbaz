<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Canonical and legacy role slugs kept compatible during the transition. */
    public const ADMIN_ROLE_SLUGS = [
        'super_admin', 'super-admin',
        'store_manager', 'section-manager',
        'order_staff',
    ];

    private const ROLE_SLUG_ALIASES = [
        'super_admin' => ['super_admin', 'super-admin'],
        'super-admin' => ['super_admin', 'super-admin'],
        'store_manager' => ['store_manager', 'section-manager'],
        'section-manager' => ['store_manager', 'section-manager'],
        'order_staff' => ['order_staff'],
    ];

    protected $fillable = ['name', 'mobile', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mobile_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function addresses(): HasMany { return $this->hasMany(Address::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function inventoryMovements(): HasMany { return $this->hasMany(InventoryMovement::class); }
    public function cart(): HasOne { return $this->hasOne(Cart::class); }
    public function wishlist(): HasOne { return $this->hasOne(Wishlist::class); }
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class); }
    public function hasRole(string $role): bool
    {
        $slugs = self::ROLE_SLUG_ALIASES[$role] ?? [$role];

        return $this->roles()->whereIn('slug', $slugs)->exists();
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($query) => $query->where('slug', $permission))
            ->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isAdminMember(): bool
    {
        return (bool) $this->is_active
            && $this->mobile_verified_at !== null
            && $this->roles()->whereIn('slug', self::ADMIN_ROLE_SLUGS)->exists();
    }
    
}
