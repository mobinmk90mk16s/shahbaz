<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'مدیر اصلی', 'slug' => 'super_admin', 'description' => 'دسترسی کامل مدیریتی'],
            ['name' => 'مدیر فروشگاه', 'slug' => 'store_manager', 'description' => 'مدیریت عملیات روزمره فروشگاه'],
            ['name' => 'مسئول سفارش‌ها', 'slug' => 'order_staff', 'description' => 'مشاهده و پیگیری سفارش‌ها'],
        ];

        foreach ($roles as $data) {
            Role::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // Preserve legacy role records and their user assignments while the app
        // transitions from the original hyphenated slugs to canonical slugs.
        $permissions = [
            ['name' => 'مشاهده داشبورد', 'slug' => 'dashboard.view'],
            ['name' => 'مشاهده سفارش‌ها', 'slug' => 'orders.view'],
            ['name' => 'تغییر وضعیت سفارش', 'slug' => 'orders.update_status'],
            ['name' => 'ثبت اطلاعات مرسوله', 'slug' => 'orders.update_tracking'],
            ['name' => 'مشاهده محصولات', 'slug' => 'products.view'],
            ['name' => 'مدیریت محصولات', 'slug' => 'products.manage'],
            ['name' => 'مدیریت دسته‌بندی‌ها', 'slug' => 'categories.manage'],
            ['name' => 'مشاهده مشتریان', 'slug' => 'customers.view'],
            ['name' => 'مدیریت تخفیف‌ها', 'slug' => 'coupons.manage'],
            ['name' => 'مدیریت بنرها', 'slug' => 'banners.manage'],
            ['name' => 'مشاهده پیام‌ها', 'slug' => 'messages.view'],
            ['name' => 'مشاهده گزارش‌ها', 'slug' => 'reports.view'],
            ['name' => 'مدیریت موجودی', 'slug' => 'inventory.manage'],
            ['name' => 'مدیریت تنظیمات فروشگاه', 'slug' => 'settings.manage'],
            ['name' => 'مدیریت اعضای پنل', 'slug' => 'admin_users.manage'],
            ['name' => 'مشاهده گزارش فعالیت مدیران', 'slug' => 'activity_logs.view'],
            // Keep existing permission slugs working for current code during migration.
            ['name' => 'مدیریت کاتالوگ (سازگاری)', 'slug' => 'catalog.manage'],
            ['name' => 'مدیریت کاربران (سازگاری)', 'slug' => 'users.manage'],
        ];

        foreach ($permissions as $data) {
            Permission::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $allPermissionIds = Permission::query()->pluck('id')->all();
        Role::query()->whereIn('slug', ['super_admin', 'super-admin'])
            ->get()->each(fn (Role $role) => $role->permissions()->sync($allPermissionIds));

        $storeManagerPermissions = [
            'dashboard.view', 'orders.view', 'orders.update_status', 'orders.update_tracking',
            'products.view', 'products.manage', 'categories.manage', 'customers.view',
            'coupons.manage', 'banners.manage', 'messages.view', 'reports.view',
            'inventory.manage', 'catalog.manage',
        ];
        $storeManagerPermissionIds = Permission::query()
            ->whereIn('slug', $storeManagerPermissions)->pluck('id')->all();
        Role::query()->whereIn('slug', ['store_manager', 'section-manager'])
            ->get()->each(fn (Role $role) => $role->permissions()->sync($storeManagerPermissionIds));

        $orderStaffPermissionIds = Permission::query()
            ->whereIn('slug', ['dashboard.view', 'orders.view', 'orders.update_status', 'orders.update_tracking'])
            ->pluck('id')->all();
        Role::query()->where('slug', 'order_staff')->firstOrFail()
            ->permissions()->sync($orderStaffPermissionIds);
    }
}
