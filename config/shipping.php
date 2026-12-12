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

            'cost' => env(
                'SHAHBAZ_STANDARD_SHIPPING_COST'
            ),

        ],

    ],

];
