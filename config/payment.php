<?php

return [
    // Cấu hình thông tin ngân hàng để khách hàng chuyển tiền
    'bank' => [
        'name' => env('BANK_NAME', 'Ngân hàng Á Châu (ACB)'),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '0377715334'),
        'account_holder' => env('BANK_ACCOUNT_HOLDER', 'PHAM NGUYEN HONG PHUC'),
        'branch' => env('BANK_BRANCH', 'Chi nhánh TP.HCM'),
        'code' => env('BANK_CODE', 'MB'),
    ],

    // Cấu hình prefix cho mã thanh toán
    'prefix' => env('PAYMENT_PREFIX', 'MB'),

    // Cấu hình thời gian hết hạn thanh toán (giờ)
    'expiry_hours' => env('PAYMENT_EXPIRY_HOURS', 48),

    // Tiền tệ
    'currency' => 'VND',
];
