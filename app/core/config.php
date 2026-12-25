<?php
return [
    'app' => [
        'name'  => env('APP_NAME', 'PawHome'),
        'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
        'url'   => env('APP_URL', ''),
    ],
    // Thông tin cửa hàng mẫu (có thể ghi đè qua file .env)
    'store' => [
        'name'               => env('STORE_NAME', 'PawHome – Phụ kiện chó mèo TP.HCM'),
        'tagline'            => env('STORE_TAGLINE', 'Chăm bé đúng cỡ, giao nhanh nội thành'),
        'address'            => env('STORE_ADDRESS', '245 Nguyễn Đình Chiểu, P. Võ Thị Sáu, Quận 3, TP.HCM'),
        'hotline'            => env('STORE_HOTLINE', '0908 123 456'),
        'email'              => env('STORE_EMAIL', 'cskh@pawhome.vn'),
        'hours'              => env('STORE_HOURS', '08:00 – 21:00 (Thứ 2 – Chủ nhật)'),
        'messenger_url'      => env('MESSENGER_URL', 'https://m.me/pawhome.vn'),
        'facebook_url'       => env('FACEBOOK_URL', 'https://facebook.com/pawhome.vn'),
        'freeship_threshold' => (int) env('FREESHIP_THRESHOLD', '400000'),
        'shipping_fee'       => (int) env('SHIPPING_FEE', '25000'),
    ],
];
