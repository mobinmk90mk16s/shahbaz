<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * نگاشت نقش‌های قبلی به سه نقش نهایی پنل.
     */
    private const ROLE_MAP = [
        'super-admin' => 'super_admin',
        'super_admin' => 'super_admin',
        'store_manager' => 'store_manager',
        'section-manager' => 'store_manager',
        'sales_assistant' => 'sales_assistant',
        'sales-assistant' => 'sales_assistant',
        'order_staff' => 'sales_assistant',
    ];

    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 16)->nullable()->unique();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 16)->nullable()->unique();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', [
                'super_admin',
                'store_manager',
                'sales_assistant',
            ]);
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role', 'is_active']);
        });

        $roleRows = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.slug', array_keys(self::ROLE_MAP))
            ->orderBy('role_user.user_id')
            ->orderByRaw(
                "FIELD(
                    roles.slug,
                    'super-admin',
                    'super_admin',
                    'store_manager',
                    'section-manager',
                    'sales_assistant',
                    'sales-assistant',
                    'order_staff'
                )"
            )
            ->get([
                'role_user.user_id',
                'roles.slug',
            ]);

        $adminRolesByUser = $roleRows->groupBy('user_id');
        $adminIds = $adminRolesByUser->keys()
            ->map(fn ($id) => (int) $id)
            ->values();

        /*
         * کاربران عادی به جدول customers منتقل می‌شوند.
         * مدیرانی که سابقهٔ خرید یا سبد دارند نیز یک رکورد مشتری می‌گیرند
         * تا اطلاعات خریدشان حفظ شود.
         */
        $customerIds = DB::table('users')
            ->when(
                $adminIds->isNotEmpty(),
                fn ($query) => $query->whereNotIn('id', $adminIds->all())
            )
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        foreach ($adminIds as $adminId) {
            if ($this->hasCustomerData($adminId)) {
                $customerIds->push($adminId);
            }
        }

        $customerIds = $customerIds->unique()->values();

        $accountColumns = [
            'id',
            'name',
            'mobile',
            'mobile_verified_at',
            'email',
            'email_verified_at',
            'password',
            'is_active',
            'remember_token',
            'created_at',
            'updated_at',
        ];

        if ($customerIds->isNotEmpty()) {
            DB::table('customers')->insertUsing(
                $accountColumns,
                DB::table('users')
                    ->whereIn('id', $customerIds->all())
                    ->select($accountColumns)
            );
        }

        if ($adminIds->isEmpty()) {
            return;
        }

        $usersById = DB::table('users')
            ->whereIn('id', $adminIds->all())
            ->get($accountColumns)
            ->keyBy('id');

        foreach ($adminRolesByUser as $userId => $assignedRoles) {
            $user = $usersById->get($userId);

            if (! $user) {
                continue;
            }

            $legacyRole = $assignedRoles->first()->slug;
            $newRole = self::ROLE_MAP[$legacyRole];

            DB::table('admins')->insert([
                'id' => $user->id,
                'name' => $user->name,
                'mobile' => $user->mobile,
                'mobile_verified_at' => $user->mobile_verified_at,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'role' => $newRole,
                'is_active' => $user->is_active,
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);
        }
    }

    /**
     * بررسی می‌کند حساب مدیر سابقهٔ متعلق به مشتری داشته باشد.
     */
    private function hasCustomerData(int $userId): bool
    {
        return DB::table('addresses')->where('user_id', $userId)->exists()
            || DB::table('orders')->where('user_id', $userId)->exists()
            || DB::table('coupon_redemptions')->where('user_id', $userId)->exists()
            || DB::table('cart_items')
                ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
                ->where('carts.user_id', $userId)
                ->exists()
            || DB::table('wishlist_items')
                ->join('wishlists', 'wishlists.id', '=', 'wishlist_items.wishlist_id')
                ->where('wishlists.user_id', $userId)
                ->exists();
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
        Schema::dropIfExists('customers');
    }
};
