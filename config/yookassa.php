<?php

return [
    'shop_id' => env('YOOKASSA_SHOP_ID', '1224152'),
    'secret_key' => env('YOOKASSA_SECRET_KEY', ''),
    'return_url' => env('YOOKASSA_RETURN_URL', '/order/success'),
    'cancel_url' => env('YOOKASSA_CANCEL_URL', '/order/cancel'),
];
