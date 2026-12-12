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

            /*
            |--------------------------------------------------------------------------
            | نقش‌های مدیریتی
            |--------------------------------------------------------------------------
            */

            $roles = [
                [
                    'name' => 'مدیر کل',
                    'slug' => Admin::ROLE_SUPER_ADMIN,
                    'description' => 'دسترسی کامل به تمام بخش‌های مدیریتی',
                ],
                [
                    'name' => 'مدیر فروشگاه',
                    'slug' => Admin::ROLE_STORE_MANAGER,
                    'description' => 'مدیریت عملیات فروشگاه',
                ],
                [
                    'name' => 'مسئول فروش',
                    'slug' => Admin::ROLE_SALES_ASSISTANT,
                    'description' => 'مدیریت عملیات مجاز سفارش‌ها',
                ],
            ];

            foreach ($roles as $role) {
                Role::updateOrCreate(
                    ['slug' => $role['slug']],
                    $role
                );
            }

            /*
            |--------------------------------------------------------------------------
            | مجوزهای مدیریتی
            |--------------------------------------------------------------------------
            */

            $permissions = [

                'dashboard.view' => 'مشاهده داشبورد',

                'catalog.manage' => 'مدیریت محصولات',

                'inventory.manage' => 'مدیریت انبار',

                'users.manage' => 'مدیریت مشتریان',

                'orders.manage' => 'مدیریت کامل سفارش‌ها',

                'orders.view' => 'مشاهده سفارش‌ها',

                'orders.process' => 'پردازش سفارش‌ها',

                'orders.cancel' => 'لغو سفارش‌ها',

                'returns.manage' => 'مدیریت مرجوعی و تعویض',

                'coupons.manage' => 'مدیریت تخفیف‌ها',

                'reports.view' => 'مشاهده گزارش‌ها',

                'finance.manage' => 'مدیریت امور مالی',

                'banners.manage' => 'مدیریت بنرهای سایت',

                'admins.manage' => 'مدیریت مدیران',

                'settings.manage' => 'مدیریت تنظیمات',

                'activity.view' => 'مشاهده فعالیت مدیران',
            ];

            foreach ($permissions as $slug => $name) {
                Permission::updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | مدیر کل
            |--------------------------------------------------------------------------
            */

            Role::where('slug', Admin::ROLE_SUPER_ADMIN)
                ->firstOrFail()
                ->permissions()
                ->sync(
                    Permission::pluck('id')->all()
                );

            /*
            |--------------------------------------------------------------------------
            | مدیر فروشگاه
            |--------------------------------------------------------------------------
            */

            Role::where('slug', Admin::ROLE_STORE_MANAGER)
                ->firstOrFail()
                ->permissions()
                ->sync(
                    Permission::whereIn('slug', [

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

                    ])->pluck('id')->all()
                );

            /*
            |--------------------------------------------------------------------------
            | مسئول فروش
            |--------------------------------------------------------------------------
            */

            Role::where('slug', Admin::ROLE_SALES_ASSISTANT)
                ->firstOrFail()
                ->permissions()
                ->sync(
                    Permission::whereIn('slug', [

                        'dashboard.view',
                        'orders.view',
                        'orders.process',

                    ])->pluck('id')->all()
                );

        });
    }
}
