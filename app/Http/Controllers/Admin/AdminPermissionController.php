<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Permission;
use App\Services\Admin\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminPermissionController extends Controller
{
    public function __construct(
        private readonly AdminActivityLogger $activityLogger
    ) {
    }

    public function edit(Admin $admin): View
    {
        abort_unless($admin->isCustomAdmin(), 404);

        return view('admin.admins.permissions', [
            'admin' => $admin->load('permissions'),
            'permissions' => Permission::query()
                ->where('slug', '!=', 'admins.manage')
                ->orderBy('name')
                ->get(),
            'selectedPermissionSlugs' => $admin->permissions
                ->pluck('slug')
                ->all(),
        ]);
    }

    public function update(
        Request $request,
        Admin $admin
    ): RedirectResponse {
        abort_unless($admin->isCustomAdmin(), 404);

        $data = $request->validate([
            'permissions' => ['sometimes', 'array', 'max:100'],
            'permissions.*' => [
                'string',
                'distinct',
                Rule::exists('permissions', 'slug'),
            ],
        ]);

        $permissionSlugs = collect($data['permissions'] ?? [])
            ->unique()
            ->values();

        if ($permissionSlugs->contains('admins.manage')) {
            throw ValidationException::withMessages([
                'permissions' => 'مدیریت ادمین‌ها فقط در اختیار مدیر کل است.',
            ]);
        }

        DB::transaction(function () use ($admin, $permissionSlugs): void {
            $lockedAdmin = Admin::query()
                ->whereKey($admin->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedAdmin->isCustomAdmin(), 404);

            $permissionIds = Permission::query()
                ->whereIn('slug', $permissionSlugs)
                ->where('slug', '!=', 'admins.manage')
                ->pluck('id')
                ->all();

            $lockedAdmin->permissions()->sync($permissionIds);

            $this->activityLogger->record(
                'admin.permissions_updated',
                $lockedAdmin,
                ['permissions' => $permissionSlugs->all()]
            );
        });

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'دسترسی‌های ادمین ذخیره شد.');
    }
}