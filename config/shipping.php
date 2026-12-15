<?php

return [
    'methods' => [
        'standard' => [
            'enabled' => env(
                'SHAHBAZ_STANDARD_SHIPPING_ENABLED',
                false
            ),

            'label' => 'ارسال استاندارد',

            'description' => 'ارسال سفارش به آدرس مشتری',

            // کرایهٔ محصول اول
            'cost' => env(
                'SHAHBAZ_STANDARD_SHIPPING_COST',
                140000
            ),

            // کرایهٔ هر محصول اضافه
            'additional_item_cost' => env(
                'SHAHBAZ_STANDARD_SHIPPING_ADDITIONAL_ITEM_COST',
                20000
            ),
        ],
    ],
];
