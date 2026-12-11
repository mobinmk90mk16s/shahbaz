<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_role', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->constrained('admins')
                ->cascadeOnDelete();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->cascadeOnDelete();

            $table->primary(['admin_id', 'role_id']);
        });

        DB::table('admin_role')->insertUsing(
            ['admin_id', 'role_id'],
            DB::table('role_user')
                ->join('admins', 'admins.id', '=', 'role_user.user_id')
                ->select('admins.id', 'role_user.role_id')
                ->distinct()
        );

        Schema::table('admin_activity_logs', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('user_id')
                ->constrained('admins')
                ->nullOnDelete();
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('user_id')
                ->constrained('admins')
                ->nullOnDelete();
        });

        Schema::table('order_status_histories', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('user_id')
                ->constrained('admins')
                ->nullOnDelete();
        });

        $adminIds = DB::table('admins')->select('id');

        DB::table('admin_activity_logs')
            ->whereNull('admin_id')
            ->whereIn('user_id', $adminIds)
            ->update(['admin_id' => DB::raw('user_id')]);

        DB::table('inventory_movements')
            ->whereNull('admin_id')
            ->whereIn('user_id', $adminIds)
            ->update(['admin_id' => DB::raw('user_id')]);

        DB::table('order_status_histories')
            ->whereNull('admin_id')
            ->whereIn('user_id', $adminIds)
            ->update(['admin_id' => DB::raw('user_id')]);
    }

    public function down(): void
    {
        Schema::table('order_status_histories', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });

        Schema::table('admin_activity_logs', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });

        Schema::dropIfExists('admin_role');
    }
};
