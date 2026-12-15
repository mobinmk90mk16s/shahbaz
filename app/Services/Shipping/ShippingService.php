<?php

namespace App\Services\Shipping;

use App\Models\StoreSetting;
use Illuminate\Validation\ValidationException;

class ShippingService
{
    public function availableMethods(int $itemCount = 1): array
    {
        $itemCount = max(1, $itemCount);
        $methods = config('shipping.methods', []);
        $available = [];

        foreach ($methods as $code => $method) {
            $enabled = StoreSetting::getValue(
                "shipping.{$code}.enabled",
                $method['enabled'] ?? false
            );

            if (! filter_var($enabled, FILTER_VALIDATE_BOOLEAN)) {
                continue;
            }

            $baseCost = $this->validateCost(
                StoreSetting::getValue(
                    "shipping.{$code}.base_cost",
                    $method['cost'] ?? null
                )
            );

            $additionalItemCost = $this->validateCost(
                StoreSetting::getValue(
                    "shipping.{$code}.additional_item_cost",
                    $method['additional_item_cost'] ?? 0
                )
            );

            if ($baseCost === null || $additionalItemCost === null) {
                continue;
            }

            $cost = $baseCost
                + (($itemCount - 1) * $additionalItemCost);

            $available[$code] = [
                'code' => $code,
                'label' => $method['label'],
                'description' => $method['description'] ?? null,
                'base_cost' => $baseCost,
                'additional_item_cost' => $additionalItemCost,
                'item_count' => $itemCount,
                'cost' => $cost,
            ];
        }

        return $available;
    }

    public function quote(
        string $methodCode,
        int $itemCount = 1
    ): array {
        $methods = $this->availableMethods($itemCount);

        if (! isset($methods[$methodCode])) {
            throw ValidationException::withMessages([
                'shipping_method' =>
                    'روش ارسال انتخاب‌شده معتبر یا فعال نیست.',
            ]);
        }

        return $methods[$methodCode];
    }

    public function calculate(
        string $methodCode,
        int $itemCount = 1
    ): int {
        return $this->quote($methodCode, $itemCount)['cost'];
    }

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