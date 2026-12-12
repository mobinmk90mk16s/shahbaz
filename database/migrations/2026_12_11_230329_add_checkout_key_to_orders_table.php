<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->uuid('checkout_key')
                ->nullable()
                ->after('order_number');

            $table->unique(
                ['customer_id', 'checkout_key'],
                'orders_customer_checkout_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropUnique(
                'orders_customer_checkout_unique'
            );

            $table->dropColumn('checkout_key');

        });
    }
};

