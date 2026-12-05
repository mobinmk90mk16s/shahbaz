<?php

namespace Tests\Feature;

use App\Models\OtpChallenge;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(string $slug = 'super_admin'): User
    {
        $role = Role::query()->create([
            'name' => 'مدیر آزمایشی',
            'slug' => $slug,
            'description' => 'نقش تست',
        ]);

        $user = new User();
        $user->forceFill([
            'name' => 'مدیر آزمایشی',
            'mobile' => '09960255684',
            'mobile_verified_at' => now(),
            'password' => Hash::make('admin-secret-123'),
            'is_active' => true,
        ])->save();
        $user->roles()->attach($role->id);

        return $user;
    }

    public function test_admin_login_requires_mobile_otp_and_password(): void
    {
        $user = $this->createAdmin();
        config(['admin.auth.development_otp_code' => '123456']);

        $this->post(route('admin.login.otp.request'), ['mobile' => '۰۹۹۶۰۲۵۵۶۸۴'])
            ->assertRedirect(route('admin.login.otp'));

        $challenge = OtpChallenge::query()
            ->where('mobile', $user->mobile)
            ->where('purpose', 'admin_login')
            ->latest('id')
            ->firstOrFail();
        $this->assertTrue(Hash::check('123456', $challenge->code_hash));

        $this->post(route('admin.login.otp.verify'), [
            'mobile' => $user->mobile,
            'code' => '123456',
        ])->assertRedirect(route('admin.login.password'));

        $this->assertGuest();

        $this->post(route('admin.login.password.submit'), [
            'password' => 'admin-secret-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $user->id,
            'action' => 'admin.login',
        ]);
    }

    public function test_customer_cannot_start_admin_login(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'مشتری',
            'mobile' => '09123456789',
            'mobile_verified_at' => now(),
            'password' => Hash::make('customer-secret'),
            'is_active' => true,
        ])->save();

        $this->post(route('admin.login.otp.request'), ['mobile' => $customer->mobile])
            ->assertRedirect(route('admin.login.otp'));

        $this->assertDatabaseMissing('otp_challenges', [
            'mobile' => $customer->mobile,
            'purpose' => 'admin_login',
        ]);
    }

    public function test_inactive_admin_is_not_allowed_into_dashboard(): void
    {
        $user = $this->createAdmin();
        $user->forceFill(['is_active' => false])->save();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_non_admin_user_gets_forbidden_for_dashboard(): void
    {
        $customer = new User();
        $customer->forceFill([
            'name' => 'مشتری',
            'mobile' => '09123456789',
            'mobile_verified_at' => now(),
            'password' => Hash::make('customer-secret'),
            'is_active' => true,
        ])->save();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
