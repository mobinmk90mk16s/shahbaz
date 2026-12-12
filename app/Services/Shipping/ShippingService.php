<?php

namespace App\Services\Shipping;

use Illuminate\Validation\ValidationException;

class ShippingService
{
    /*
    |--------------------------------------------------------------------------
    | دریافت روش‌های ارسال فعال
    |--------------------------------------------------------------------------
    */

    public function availableMethods(): array
    {
        $methods = config('shipping.methods', []);

        $available = [];

        foreach ($methods as $code => $method) {

            if (! ($method['enabled'] ?? false)) {
                continue;
            }

            $cost = $this->validateCost(
                $method['cost'] ?? null
            );

            if ($cost === null) {
                continue;
            }

            $available[$code] = [

                'code' => $code,

                'label' => $method['label'],

                'description' =>
                    $method['description'] ?? null,

                'cost' => $cost,

            ];
        }

        return $available;
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت اطلاعات یک روش ارسال معتبر
    |--------------------------------------------------------------------------
    */

    public function quote(string $methodCode): array
    {
        $methods = $this->availableMethods();

        if (! isset($methods[$methodCode])) {

            throw ValidationException::withMessages([
                'shipping_method' =>
                    'روش ارسال انتخاب‌شده معتبر یا فعال نیست.',
            ]);
        }

        return $methods[$methodCode];
    }

    /*
    |--------------------------------------------------------------------------
    | محاسبه هزینه ارسال
    |--------------------------------------------------------------------------
    */

    public function calculate(string $methodCode): int
    {
        return $this->quote($methodCode)['cost'];
    }

    /*
    |--------------------------------------------------------------------------
    | اعتبارسنجی هزینه ارسال
    |--------------------------------------------------------------------------
    */

    private function validateCost(mixed $value): ?int
    {
        if (! is_int($value) && ! is_string($value)) {
            return null;
        }

        $cost = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                ],
            ]
        );

        return $cost === false
            ? null
            : $cost;
    }
}
