
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ابتدا Foreign Key قبلی حذف می‌شود.
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // حالا user_id اختیاری می‌شود.
        Schema::table('addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->change();
        });

        // ارتباط قبلی با users حفظ می‌شود.
        Schema::table('addresses', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->index(
                ['customer_id', 'is_default'],
                'addresses_customer_default_index'
            );
        });
    }

    public function down(): void
    {
        // اگر آدرس مستقلی برای مشتری جدید وجود داشته باشد،
        // اجازه بازگشت به ساختار قبلی داده نمی‌شود.
        if (DB::table('addresses')->whereNull('user_id')->exists()) {
          throw new \RuntimeException(
                'Rollback متوقف شد: آدرس‌هایی وجود دارند که فقط به customers متصل هستند.'
            );
        }

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex('addresses_customer_default_index');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable(false)
                ->change();
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};

