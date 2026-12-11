<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('user_id')
                ->constrained('customers')
                ->cascadeOnDelete();
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->unique()
                ->after('user_id')
                ->constrained('customers')
                ->cascadeOnDelete();
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->unique()
                ->after('user_id')
                ->constrained('customers')
                ->cascadeOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('user_id')
                ->constrained('customers')
                ->nullOnDelete();
        });

        Schema::table('coupon_redemptions', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('user_id')
                ->constrained('customers')
                ->nullOnDelete();
        });

        foreach ([
            'addresses',
            'carts',
            'wishlists',
            'orders',
            'coupon_redemptions',
        ] as $table) {
            DB::table($table)
                ->whereNull('customer_id')
                ->whereIn('user_id', DB::table('customers')->select('id'))
                ->update(['customer_id' => DB::raw('user_id')]);
        }
    }

    public function down(): void
    {
        $this->ensureNoCustomerOnlyLinks();

        foreach ([
            'addresses',
            'carts',
            'wishlists',
            'orders',
            'coupon_redemptions',
        ] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['customer_id']);
                $table->dropColumn('customer_id');
            });
        }
    }

    /**
     * از rollback جلوگیری می‌کند اگر رکوردی فقط customer_id داشته باشد.
     */
    private function ensureNoCustomerOnlyLinks(): void
    {
        foreach ([
            'addresses',
            'carts',
            'wishlists',
            'orders',
            'coupon_redemptions',
        ] as $table) {
            $hasCustomerOnlyRows = DB::table($table)
                ->whereNotNull('customer_id')
                ->whereNull('user_id')
                ->exists();

            if ($hasCustomerOnlyRows) {
                throw new \RuntimeException(
                    "Rollback متوقف شد: جدول {$table} رکوردهایی دارد که فقط به customer_id متصل‌اند."
                );
            }
        }
    }
};
