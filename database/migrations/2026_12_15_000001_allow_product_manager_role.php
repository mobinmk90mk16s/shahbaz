<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table): void {
            $table->string('role', 80)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('admins')->where('role', 'product_manager')->exists()) {
            throw new RuntimeException(
                'ابتدا نقش product_manager را از مدیران حذف کنید؛ سپس Migration را برگردانید.'
            );
        }

        Schema::table('admins', function (Blueprint $table): void {
            $table->enum('role', [
                'super_admin',
                'store_manager',
                'sales_assistant',
            ])->change();
        });
    }
};