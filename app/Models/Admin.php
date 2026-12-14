<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_STORE_MANAGER = 'store_manager';

    public const ROLE_SALES_ASSISTANT = 'sales_assistant';

    public const ROLE_CUSTOM_ADMIN = 'admin';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_STORE_MANAGER,
        self::ROLE_SALES_ASSISTANT,
        self::ROLE_CUSTOM_ADMIN,
    ];

    public const SALES_ASSISTANT_PERMISSIONS = [
        'dashboard.view',
        'catalog.manage',
        'inventory.manage',
        'orders.view',
        'orders.process',
    ];

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mobile_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'admin_role',
            'admin_id',
            'role_id'
        );
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'admin_permission',
            'admin_id',
            'permission_id'
        );
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(AdminActivityLog::class, 'admin_id');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'admin_id');
    }

    public function orderStatusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'admin_id');
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active || ! $this->isAdminMember()) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        // مدیریت ادمین‌ها و Permissionها فقط برای مدیر کل است.
        if ($permission === 'admins.manage') {
            return false;
        }

        if ($this->isCustomAdmin()) {
            return $this->permissions()
                ->where('slug', $permission)
                ->exists();
        }

        if ($this->isSalesAssistant()) {
            return in_array(
                $permission,
                self::SALES_ASSISTANT_PERMISSIONS,
                true
            );
        }

        return Role::query()
            ->where('slug', $this->role)
            ->whereHas(
                'permissions',
                fn ($query) => $query->where('slug', $permission)
            )
            ->exists();
    }

    public function isAdminMember(): bool
    {
        return in_array($this->role, self::ROLES, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN);
    }

    public function isStoreManager(): bool
    {
        return $this->hasRole(self::ROLE_STORE_MANAGER);
    }

    public function isSalesAssistant(): bool
    {
        return $this->hasRole(self::ROLE_SALES_ASSISTANT);
    }

    public function isCustomAdmin(): bool
    {
        return $this->hasRole(self::ROLE_CUSTOM_ADMIN);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'مدیر کل',
            self::ROLE_STORE_MANAGER => 'مدیر فروشگاه',
            self::ROLE_SALES_ASSISTANT => 'دستیار فروش دوم',
            self::ROLE_CUSTOM_ADMIN => 'ادمین',
            default => 'نقش نامشخص',
        };
    }
}
