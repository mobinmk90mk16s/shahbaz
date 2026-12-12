
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('reserved_quantity')
                ->default(0)
                ->after('quantity');
        });
    }

    public function down(): void
    {
        if (DB::table('order_items')
            ->where('reserved_quantity', '>', 0)
            ->exists()) {

            throw new \RuntimeException(
                'به دلیل وجود رزرو فعال، بازگشت Migration امکان‌پذیر نیست.'
            );
        }

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('reserved_quantity');
        });
    }
};
