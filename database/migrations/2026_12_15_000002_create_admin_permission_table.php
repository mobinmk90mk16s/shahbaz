<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_permission', function (Blueprint $table): void {
            $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['admin_id', 'permission_id']);
        });

        $legacyRoleId = DB::table('roles')
            ->where('slug', 'product_manager')
            ->value('id');

        if (! $legacyRoleId) {
            return;
        }

        $legacyAdmins = DB::table('admins')
            ->where('role', 'product_manager')
            ->pluck('id');

        $legacyPermissionIds = DB::table('permission_role')
            ->where('role_id', $legacyRoleId)
            ->pluck('permission_id');

        foreach ($legacyAdmins as $adminId) {
            foreach ($legacyPermissionIds as $permissionId) {
                DB::table('admin_permission')->insertOrIgnore([
                    'admin_id' => $adminId,
                    'permission_id' => $permissionId,
                ]);
            }
        }

        if ($legacyAdmins->isNotEmpty()) {
            DB::table('admins')
                ->whereIn('id', $legacyAdmins)
                ->update(['role' => 'admin']);

            DB::table('admin_role')
                ->where('role_id', $legacyRoleId)
                ->whereIn('admin_id', $legacyAdmins)
                ->delete();
        }
    }

    public function down(): void
    {
        if (DB::table('admin_permission')->exists()) {
            throw new RuntimeException(
                'Rollback متوقف شد تا دسترسی‌های اختصاصی مدیرها حذف نشود.'
            );
        }

        Schema::dropIfExists('admin_permission');
    }
};