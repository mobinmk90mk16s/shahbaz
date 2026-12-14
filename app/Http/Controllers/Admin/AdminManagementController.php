<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Permission;
use App\Services\Admin\AdminActivityLogger;
use App\Support\PhoneNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    public function __construct(
        private readonly AdminActivityLogger $activityLogger
    ) {
    }

    public function index(): View
    {
        return view('admin.admins.index', [
            'admins' => Admin::query()
                ->with('permissions')
                ->orderBy('name')
                ->paginate(20),

            'permissions' => Permission::query()
                ->where('slug', '!=', 'admins.manage')
                ->orderBy('slug')
                ->get(),

            'currentAdminId' => request()->user('admin')?->id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'mobile' => PhoneNormalizer::normalize(
                (string) $request->input('mobile')
            ),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => [
                'required',
                'string',
                'regex:/^09\d{9}$/',
                Rule::unique('admins', 'mobile'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('admins', 'email'),
            ],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'role' => [
                'required',
                Rule::in([
                    Admin::ROLE_CUSTOM_ADMIN,
                    Admin::ROLE_SALES_ASSISTANT,
                ]),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'slug'),
            ],
        ]);

        if (
            $data['role'] === Admin::ROLE_CUSTOM_ADMIN
            && in_array('admins.manage', $data['permissions'] ?? [], true)
        ) {
            throw ValidationException::withMessages([
                'permissions' => 'فقط مدیر کل می‌تواند ادمین‌ها و دسترسی‌ها را مدیریت کند.',
            ]);
        }

        DB::transaction(function () use ($data): void {
            $admin = Admin::query()->create([
                'name' => $data['name'],
                'mobile' => $data['mobile'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => $data['role'],
                'is_active' => true,
            ]);

            $admin->forceFill([
                'mobile_verified_at' => now(),
            ])->save();

            if ($data['role'] === Admin::ROLE_CUSTOM_ADMIN) {
                $permissionIds = Permission::query()
                    ->whereIn('slug', $data['permissions'] ?? [])
                    ->where('slug', '!=', 'admins.manage')
                    ->pluck('id')
                    ->all();

                $admin->permissions()->sync($permissionIds);
            } else {
                // دستیار فروش دوم فقط دسترسی ثابت نقش خود را می‌گیرد.
                $admin->permissions()->sync([]);
            }

            $this->activityLogger->record(
                'admin.created',
                $admin,
                [
                    'role' => $data['role'],
                    'permissions' => $data['role'] === Admin::ROLE_CUSTOM_ADMIN
                        ? ($data['permissions'] ?? [])
                        : Admin::SALES_ASSISTANT_PERMISSIONS,
                ]
            );
        });

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'حساب مدیر ایجاد شد.');
    }

    public function update(Request $request, Admin $admin): RedirectResponse
    {
        $request->merge([
            'mobile' => PhoneNormalizer::normalize(
                (string) $request->input('mobile')
            ),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => [
                'required',
                'string',
                'regex:/^09\d{9}$/',
                Rule::unique('admins', 'mobile')->ignore($admin->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
        ]);

        $admin->update([
            'name' => $data['name'],
            'mobile' => $data['mobile'],
            'email' => $data['email'] ?? null,
        ]);

        $admin->forceFill([
            'mobile_verified_at' => now(),
        ])->save();

        $this->activityLogger->record('admin.updated', $admin);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'اطلاعات ادمین ذخیره شد.');
    }

    public function updateStatus(
        Request $request,
        Admin $admin
    ): RedirectResponse {
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $active = (bool) $data['is_active'];
        $actor = $request->user('admin');

        if ($actor?->is($admin) && ! $active) {
            throw ValidationException::withMessages([
                'is_active' => 'نمی‌توانید حساب خودتان را غیرفعال کنید.',
            ]);
        }

        DB::transaction(function () use ($admin, $active): void {
            $activeSuperAdmins = Admin::query()
                ->where('role', Admin::ROLE_SUPER_ADMIN)
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $lockedAdmin = Admin::query()
                ->whereKey($admin->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                ! $active
                && $lockedAdmin->isSuperAdmin()
                && $activeSuperAdmins->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'is_active' => 'آخرین مدیر کل فعال را نمی‌توان غیرفعال کرد.',
                ]);
            }

            $lockedAdmin->update(['is_active' => $active]);

            $this->activityLogger->record(
                $active ? 'admin.activated' : 'admin.deactivated',
                $lockedAdmin
            );
        });

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'وضعیت ادمین تغییر کرد.');
    }
}