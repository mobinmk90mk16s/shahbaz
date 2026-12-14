<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $roles = [
                [
                    'name' => 'مدیر کل',
                    'slug' => Admin::ROLE_SUPER_ADMIN,
                    'description' => 'دسترسی کامل به بخش‌های مدیریتی',
                ],
                [
                    'name' => 'مدیر فروشگاه',
                    'slug' => Admin::ROLE_STORE_MANAGER,
                    'description' => 'مدیریت عملیات فروشگاه',
                ],
                [
                    'name' => 'دستیار فروش دوم',
                    'slug' => Admin::ROLE_SALES_ASSISTANT,
                    'description' => 'دسترسی ثابت به محصولات، انبار و سفارش‌ها',
                ],
            ];

            foreach ($roles as $role) {
                Role::updateOrCreate(
                    ['slug' => $role['slug']],
                    $role
                );
            }

            $permissions = [
                'dashboard.view' => 'مشاهده داشبورد',
                'catalog.manage' => 'مدیریت کاتالوگ محصولات',
                'inventory.manage' => 'مدیریت موجودی انبار',
                'users.manage' => 'مدیریت مشتریان',
                'orders.manage' => 'مدیریت کامل سفارش‌ها',
                'orders.view' => 'مشاهده سفارش‌ها',
                'orders.process' => 'پردازش سفارش‌ها',
                'orders.cancel' => 'لغو سفارش‌ها',
                'returns.manage' => 'مدیریت مرجوعی‌ها',
                'coupons.manage' => 'مدیریت کدهای تخفیف',
                'reports.view' => 'مشاهده گزارش‌ها',
                'finance.manage' => 'مدیریت امور مالی',
                'banners.manage' => 'مدیریت بنرهای سایت',
                'admins.manage' => 'مدیریت ادمین‌ها و دسترسی‌ها',
                'settings.manage' => 'مدیریت تنظیمات فروشگاه',
                'activity.view' => 'مشاهده فعالیت مدیرها',
            ];

            foreach ($permissions as $slug => $name) {
                Permission::updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name]
                );
            }

            $permissionIds = Permission::query()->pluck('id', 'slug');

            $rolePermissions = [
                Admin::ROLE_SUPER_ADMIN => array_keys($permissions),

                Admin::ROLE_STORE_MANAGER => [
                    'dashboard.view',
                    'catalog.manage',
                    'inventory.manage',
                    'orders.manage',
                    'orders.view',
                    'orders.process',
                    'orders.cancel',
                    'returns.manage',
                    'coupons.manage',
                    'reports.view',
                ],

                Admin::ROLE_SALES_ASSISTANT => Admin::SALES_ASSISTANT_PERMISSIONS,
            ];

            foreach ($rolePermissions as $roleSlug => $slugs) {
                $role = Role::query()
                    ->where('slug', $roleSlug)
                    ->firstOrFail();

                $ids = collect($slugs)
                    ->map(fn (string $slug) => $permissionIds->get($slug))
                    ->filter()
                    ->values()
                    ->all();

                // اجرای دوباره، دسترسی‌های قبلی را حذف نمی‌کند.
                $role->permissions()->syncWithoutDetaching($ids);
            }
        });
    }
}
