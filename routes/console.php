<?php

use App\Models\Admin;
use App\Models\Role;
use App\Support\PhoneNormalizer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('shahbaz:make-super-admin {mobile}', function (string $mobile) {
    $mobile = PhoneNormalizer::normalize($mobile);

    $admin = Admin::query()
        ->where('mobile', $mobile)
        ->first();

    if (! $admin || ! $admin->mobile_verified_at || ! $admin->is_active) {
        $this->error(
            'حساب مدیریتی فعال و دارای شماره موبایل تأییدشده پیدا نشد.'
        );

        return Command::FAILURE;
    }

    $admin->forceFill([
        'role' => Admin::ROLE_SUPER_ADMIN,
    ])->save();

    $role = Role::query()
        ->where('slug', 'super-admin')
        ->firstOrFail();

    $admin->roles()->syncWithoutDetaching([$role->id]);

    $this->info('نقش مدیر کل به حساب مدیریتی موردنظر اختصاص داده شد.');

    return Command::SUCCESS;
})->purpose('Assign the super-admin role to an existing admin account');


/*
|--------------------------------------------------------------------------
| Order Cycle Scheduler
|--------------------------------------------------------------------------
*/

\Illuminate\Support\Facades\Schedule::command(
    'shahbaz:expire-unpaid-orders'
)
    ->everyMinute()
    ->withoutOverlapping(10);
