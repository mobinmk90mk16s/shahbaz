<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreSettingsController extends Controller
{
    public function index(): View
    {
        $this->authorizeSuperAdmin();

        $shipping = (array) config(
            'shipping.methods.standard',
            []
        );

        $settings = [
            'store_phone' => StoreSetting::getValue(
                'store.phone',
                '+98 912 854 3630'
            ),

            'store_address' => StoreSetting::getValue(
                'store.address',
                'قم، بلوار شهید مفتح، مفتح ۱، محلهٔ بکایی'
            ),

            'shipping_enabled' => (bool) StoreSetting::getValue(
                'shipping.standard.enabled',
                $shipping['enabled'] ?? false
            ),

            'shipping_base_cost' => (int) StoreSetting::getValue(
                'shipping.standard.base_cost',
                $shipping['cost'] ?? 140000
            ),

            'shipping_additional_item_cost' => (int) StoreSetting::getValue(
                'shipping.standard.additional_item_cost',
                $shipping['additional_item_cost'] ?? 20000
            ),

            'return_window_hours' => (int) StoreSetting::getValue(
                'returns.window_hours',
                48
            ),

            'inventory_default_low_stock_threshold' => (int) StoreSetting::getValue(
                'inventory.default_low_stock_threshold',
                5
            ),

            'catalog_per_page' => (int) StoreSetting::getValue(
                'catalog.per_page',
                12
            ),

            'seo_title' => StoreSetting::getValue(
                'seo.title',
                'شهباز | فروشگاه اینترنتی پوشاک'
            ),

            'seo_description' => StoreSetting::getValue(
                'seo.description',
                'دنیای پوشاک شهباز؛ انتخابی برای هر سلیقه و هر سبک زندگی.'
            ),
        ];

        return view('admin.settings.index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $admin = $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'store_phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+?[0-9\s()\-]{8,20}$/',
            ],

            'store_address' => [
                'required',
                'string',
                'max:500',
            ],

            'shipping_enabled' => [
                'nullable',
                'boolean',
            ],

            'shipping_base_cost' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'shipping_additional_item_cost' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'return_window_hours' => [
                'required',
                'integer',
                'min:1',
                'max:720',
            ],

            'inventory_default_low_stock_threshold' => [
                'required',
                'integer',
                'min:0',
                'max:10000',
            ],

            'catalog_per_page' => [
                'required',
                'integer',
                'in:8,12,16,24',
            ],

            'seo_title' => [
                'required',
                'string',
                'max:180',
            ],

            'seo_description' => [
                'required',
                'string',
                'max:320',
            ],
        ], [
            'store_phone.regex' =>
                'شماره تماس را با قالب معتبر وارد کنید.',

            'store_address.required' =>
                'نشانی فروشگاه الزامی است.',

            'shipping_base_cost.integer' =>
                'هزینهٔ ارسال باید عددی باشد.',

            'shipping_additional_item_cost.integer' =>
                'هزینهٔ کالای اضافه باید عددی باشد.',

            'return_window_hours.integer' =>
                'مهلت مرجوعی باید به ساعت و به‌صورت عدد وارد شود.',

            'inventory_default_low_stock_threshold.integer' =>
                'آستانهٔ موجودی کم باید عددی باشد.',

            'catalog_per_page.in' =>
                'تعداد محصولات صفحه باید یکی از گزینه‌های مجاز باشد.',
        ]);

        DB::transaction(function () use (
            $request,
            $validated,
            $admin
        ): void {
            StoreSetting::setMany([
                'store.phone' => trim($validated['store_phone']),
                'store.address' => trim($validated['store_address']),

                'shipping.standard.enabled' =>
                    $request->boolean('shipping_enabled'),

                'shipping.standard.base_cost' =>
                    (int) $validated['shipping_base_cost'],

                'shipping.standard.additional_item_cost' =>
                    (int) $validated['shipping_additional_item_cost'],

                'returns.window_hours' =>
                    (int) $validated['return_window_hours'],

                'inventory.default_low_stock_threshold' =>
                    (int) $validated['inventory_default_low_stock_threshold'],

                'catalog.per_page' =>
                    (int) $validated['catalog_per_page'],

                'seo.title' =>
                    trim($validated['seo_title']),

                'seo.description' =>
                    trim($validated['seo_description']),
            ], $admin->id);
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تنظیمات فروشگاه ذخیره شد.');
    }

    private function authorizeSuperAdmin(): Admin
    {
        $admin = request()->user('admin');

        abort_unless(
            $admin instanceof Admin
            && $admin->is_active
            && $admin->isSuperAdmin(),
            403
        );

        return $admin;
    }
}